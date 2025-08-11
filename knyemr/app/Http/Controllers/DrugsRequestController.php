<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Admission;
use App\Models\ClinicDocument;
use App\Models\DrugsRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

class DrugsRequestController extends Controller{
    
    // public function index(Request $request, $id){

    //     $patient_id = $id;
    //     $patient = Patient::findOrFail($patient_id);

    //     $documents = DB::table('drugs_requests')
    //                 ->join('users', 'users.id', '=', 'drugs_requests.user_id')
    //                 ->select('drugs_requests.id as drug_id', 'drugs_requests.drug_name', 'drugs_requests.drug_quantity', 
    //                 'drugs_requests.created_at', 'drugs_requests.dosage', 'users.name as doc_name')
    //                 ->where('drugs_requests.patient_id', '=', $patient_id) 
    //                 ->latest()
    //                 ->paginate(10);

    //     $data = [
    //         'patient_id'=> $patient_id,
    //         'patient'=> $patient,  
    //         'documents'=> $documents,  
    //     ];
    //     return view('drugs_requests.index', $data);
    // }

    public function index(Request $request, $id){

        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);
    
        // Get unique created_at values
        $uniqueDates = DB::table('drugs_requests')
            ->select(DB::raw('DATE(created_at) as request_date'))
            ->where('patient_id', '=', $patient_id)
            ->groupBy('request_date')
            ->orderBy('request_date', 'desc') // Order by request_date in descending order
            ->get()
            ->pluck('request_date');// Get unique dates as an array

    
        // Fetch drugs for each unique date
        $documents = [];
        foreach ($uniqueDates as $date) {
            $drugs = DB::table('drugs_requests')
                ->join('users', 'users.id', '=', 'drugs_requests.user_id')
                ->select('drugs_requests.id as drug_id', 'drugs_requests.drug_name', 'drugs_requests.drug_quantity', 
                    'drugs_requests.created_at', 'drugs_requests.dosage', 'users.name as doc_name')
                ->where('drugs_requests.patient_id', '=', $patient_id)
                ->whereDate('drugs_requests.created_at', '=', $date)
                ->latest()
                ->get();
    
            $documents[$date] = $drugs;
        }
    
        $data = [
            'patient_id' => $patient_id,
            'patient' => $patient,  
            'documents' => $documents,  
        ];
    
        return view('drugs_requests.index', $data);
    }    
    

    public function index_today(Request $request, $id){

        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);

        $currentDate = Carbon::now()->format('Y-m-d');
        $documents = DB::table('drugs_requests')
            ->join('users', 'users.id', '=', 'drugs_requests.user_id')
            ->select('drugs_requests.id as drug_id', 'drugs_requests.drug_name', 'drugs_requests.drug_quantity', 
                'drugs_requests.created_at', 'drugs_requests.dosage', 'users.name as doc_name')
            ->where('drugs_requests.patient_id', '=', $patient_id) 
            ->whereDate('drugs_requests.created_at', $currentDate)
            ->latest()
            ->paginate(10);

        $data = [
            'patient_id'=> $patient_id,
            'patient'=> $patient,  
            'documents'=> $documents,
            'today'=> $currentDate,  
        ];

        return view('drugs_requests.index_today', $data);
    }

    public function validatedrugs(Request $request){
        $patient_id = $request->patient_id;
        $user_id = $request->user()->id;
        $inputs = $request->input('inputs');

        try {
            foreach ($inputs as $input) {
                DrugsRequest::create([
                    'patient_id' => $patient_id,
                    'user_id' => $user_id,
                    'drug_quantity' => $input['quantity'],
                    'dosage' => $input['dosage'],
                    'drug_name' => $input['drug'],
                ]);
            }
        
            //return back()->with("message", "Ordonnance a été enregistrée avec succès");
            return redirect()->route('patient-medications-today', ['id' => $patient_id])->with("message", "Ordonnance a été enregistrée avec succès");
        } catch (\Exception $e) {
            return back()->with("error", "Une erreur s'est produite lors de la création de l'ordonnance : " . $e->getMessage());
        }

    }

    public function deleteadrug(Request $request){
      
        $d_id = $request->did;
        $catserv = DrugsRequest::find($d_id)->delete();
        
        if ($catserv) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
  
    }

    public function printing_drugs(Request $request, Authenticatable $user){
        $patient_id = $request->patient_id;
        $date = $request->date;

        $patient = Patient::findOrFail($patient_id);

        $drugs = DB::table('drugs_requests')
        ->join('users', 'users.id', '=', 'drugs_requests.user_id')
        ->select('drugs_requests.id as drug_id', 'drugs_requests.drug_name', 'drugs_requests.drug_quantity', 
            'drugs_requests.created_at', 'drugs_requests.dosage', 'users.name as doc_name')
        ->where('drugs_requests.patient_id', '=', $patient_id)
        ->whereDate('drugs_requests.created_at', $date)
        ->latest()
        ->get();

        $currentDate = Carbon::now()->format('Y-m-d');

         // Somewhere in your code
         $pdfOptions = new Options();
         $pdfOptions->set('isRemoteEnabled', true);
 
         $pdf = new Dompdf($pdfOptions);
 
         $view = view('pdf.medical_prescription_pdf', compact('drugs', 'patient', 'currentDate'));
         $html = $view->render();
 
         $pdf->loadHtml($html);

         $pdf->setPaper('A4', 'portrait');

         $pdf->render();
 
         $fileName = 'receipt' . Carbon::now()->format('Ymd_His') . '.pdf';

         Storage::disk('public')->put($fileName, $pdf->output());

         $downloadLink = asset('storage/' . $fileName);
         return redirect($downloadLink);
    }
}
