<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Admission;
use App\Models\OutSidePres;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;

class OutSidePresController extends Controller{
    
    public function patient_prescriptions(Request $request, $id){

        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);

        $documents = DB::table('out_side_pres')
                    ->join('users', 'users.id', '=', 'out_side_pres.user_id')
                    ->select('out_side_pres.id as pres_id', 'out_side_pres.content', 'users.name as doc_name', 'out_side_pres.created_at',)
                    ->where('out_side_pres.patient_id', '=', $patient_id) 
                    ->latest()
                    ->paginate(10);

        $data = [
            'patient_id'=> $patient_id,
            'patient'=> $patient,  
            'documents'=> $documents,  
        ];
        return view('outsidepres.patient_prescriptions', $data);
    }

    public function addoutsidepres(Request $request){
        $patient_id = $request->patient_id;
        $user_id = $request->user()->id;
        $content = $request->content;

        try {
                OutSidePres::create([
                    'patient_id' => $patient_id,
                    'user_id' => $user_id,
                    'content' => $content,
                    'delete_status' => false,
                ]);
        
            //return back()->with("message", "Ordonnance a été enregistrée avec succès");
            return redirect()->route('patient-prescriptions', ['id' => $patient_id])->with("message", "Ordonnance a été crée avec succès");
        } catch (\Exception $e) {
            return back()->with("error", "Une erreur s'est produite lors de la création de l'ordonnance : " . $e->getMessage());
        }

    }

    public function outsidepres_edit(Request $request){
        $id = $request->id;
      
        $pres = OutSidePres::find($id);
        return response()->json($pres);
    }

    public function outsidepres_update(Request $request){

        $affected = DB::table('out_side_pres')
                  ->where('id', $request->pres_id)
                  ->update([
                    'content' => $request->content,
                  ]);
  
        return back()->with("message", "L'Ordonnace a été modifié avec succès");
    }

    public function outsidepres_show(Request $request){
        $id = $request->id;
    
        $pres = OutSidePres::find($id);
    
        if ($pres) {
            $patient = Patient::find($pres->patient_id);
    
            if ($patient) {
                $patientName = $patient->lname;
    
                return response()->json([
                    'prescription' => $pres->content,
                    'patient_name' => $patientName,
                ]);
            } else {
                return response()->json(['error' => 'Patient not found.'], 404);
            }
        } else {
            return response()->json(['error' => 'Prescription not found.'], 404);
        }
    }

    public function printing_outsidepres(Request $request){
        $pres_id = $request->presid;

        $pres = OutSidePres::find($pres_id);

        if ($pres) {
            $patient = Patient::find($pres->patient_id);
    
            if ($patient) {

                $currentDate = Carbon::now()->format('Y-m-d');

                // Somewhere in your code
                $pdfOptions = new Options();
                $pdfOptions->set('isRemoteEnabled', true);
        
                $pdf = new Dompdf($pdfOptions);
        
                $view = view('pdf.outside_prescription_pdf', compact('pres', 'patient', 'currentDate'));
                $html = $view->render();
        
                $pdf->loadHtml($html);
       
                $pdf->setPaper('A4', 'portrait');
       
                $pdf->render();
        
                $fileName = 'ordonnance' . Carbon::now()->format('Ymd_His') . '.pdf';
       
                Storage::disk('public')->put($fileName, $pdf->output());
       
                $downloadLink = asset('storage/' . $fileName);
                return redirect($downloadLink);


            } else {
                return back()->with("message", "Patient non trouvé");
            }
        } else {
            return back()->with("message", "Prescription non trouvée");
        }

    }
    
}
