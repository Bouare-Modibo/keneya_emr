<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Admission;
use App\Models\ClinicDocument;
use App\Models\DrugsRequest;
use App\Models\OrdonnanceDrug;
use Illuminate\Http\Request;
use App\Models\PharmacyInventory;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

class DrugsRequestController extends Controller{

    public function index(Request $request, $id){

        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);
    
        // Récupérer toutes les ordonnances (OrdonnanceDrug) pour ce patient
        $ordonnances = OrdonnanceDrug::where('patient_id', $patient_id)  // Changer user_id en patient_id
            ->orderBy('created_at', 'desc') // Afficher les ordonnances par date décroissante
            ->get();
    
        // Créer un tableau pour chaque ordonnance avec ses médicaments associés
        $documents = [];
        foreach ($ordonnances as $ordo) {
            // Récupérer les médicaments associés à cette ordonnance
            $drugs = DB::table('drugs_requests')
                ->join('users', 'users.id', '=', 'drugs_requests.user_id')
                ->select('drugs_requests.id as drug_id', 'drugs_requests.drug_name', 'drugs_requests.drug_quantity',
                    'drugs_requests.dosage', 'drugs_requests.total_price', 'users.name as doc_name')
                ->where('drugs_requests.ordonnance_drug_id', '=', $ordo->id)
                ->get();

            $total = $drugs->sum('total_price');
    
            // Ajouter cette ordonnance et ses médicaments à la collection
            $documents[$ordo->name] = [
                'ordonnance' => $ordo,
                'drugs' => $drugs,
                'calculated_total' => $total
            ];
        }
    
        // Retourner la vue avec les ordonnances et les médicaments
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
    
        // Récupérer les ordonnances créées aujourd'hui
        $ordonnances = OrdonnanceDrug::where('patient_id', $patient_id)
            ->whereDate('created_at', now()->toDateString()) // Filtrer pour aujourd'hui
            ->orderBy('created_at', 'desc')
            ->get();
    
        $documents = [];
    
        foreach ($ordonnances as $ordo) {
            $drugs = DB::table('drugs_requests')
                ->join('users', 'users.id', '=', 'drugs_requests.user_id')
                ->select(
                    'drugs_requests.id as drug_id',
                    'drugs_requests.drug_name',
                    'drugs_requests.drug_quantity',
                    'drugs_requests.dosage',
                    'drugs_requests.total_price',
                    'users.name as doc_name'
                )
                ->where('drugs_requests.ordonnance_drug_id', '=', $ordo->id)
                ->get();
    
            $total = $drugs->sum('total_price');
    
            $documents[$ordo->name] = [
                'ordonnance' => $ordo,
                'drugs' => $drugs,
                'calculated_total' => $total
            ];
        }
    
        return view('drugs_requests.index_today', [
            'patient_id' => $patient_id,
            'patient' => $patient,
            'documents' => $documents,
        ]);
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
        $ordi = $request->ordo_id;
        
        $patient = Patient::findOrFail($patient_id);
        
        $drugs = DB::table('drugs_requests')
            ->join('users', 'users.id', '=', 'drugs_requests.user_id')
            ->select(
                'drugs_requests.id as drug_id',
                'drugs_requests.drug_name',
                'drugs_requests.drug_quantity',
                'drugs_requests.created_at',
                'drugs_requests.dosage',
                'users.name as doc_name'
            )
            ->where('drugs_requests.patient_id', $patient_id)
            ->where('drugs_requests.ordonnance_drug_id', $ordi) // Filter by ordonnance ID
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

    public function creating_ordonance(Request $request, Authenticatable $user, $id){
        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);
        $drugs = PharmacyInventory::all();

        $data = [
            'patient_id' => $patient_id,
            'patient' => $patient,
            'drugs' => $drugs,
        ];

        return view('drugs_requests.creating_ordonance_form', $data);

    }
}
