<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Admission;
use App\Models\ClinicDocument;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;

class ClinicDocumentController extends Controller{
    
    public function index(Request $request, $id){
        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);

        $documents = DB::table('clinic_documents')
                    ->join('users', 'users.id', '=', 'clinic_documents.user_id')
                    ->select('clinic_documents.id as record_id', 'clinic_documents.created_at', 'users.name as doc_name')
                    ->where('clinic_documents.patient_id', '=', $patient_id) 
                    ->latest()
                    ->paginate(10);

        $data = [
            'patient_id'=> $patient_id,
            'patient'=> $patient,  
            'documents'=> $documents,  
        ];
        return view('clinic_document.index', $data);
    }

    public function create(Request $request){

        $patient_id = $request->patient_id;
        try {
            $cd = ClinicDocument::create([
                'patient_id' => $patient_id,
                'user_id' => $request->user()->id,
                'sysmptoms' => $request->sysmptoms,
                'clinic_exams' => $request->clinic_exams,
                'treatment_plans' => $request->treatment_plans,
                'direct_question' => $request->direct_question,

                'hypothese_diagnostic' => $request->hypothese_diagnostic,
                'diagnostic_retenu' => $request->diagnostic_retenu,
                'suivi' => $request->suivi,
            ]);
        
            return back()->with("message", "La documentation a été créée avec succès");
        } catch (QueryException $e) {
            return back()->with("error", "Une erreur s'est produite lors de la création de la documentation : " . $e->getMessage());
        }
    }

    public function get_cd(Request $request){
        $record_id = $request->id;
        $cd = ClinicDocument::find($record_id);

        return response()->json($cd);
    }

    public function get_all_cd(Request $request){
        
        $patient_id = $request->id;
        $patient = Patient::findOrFail($patient_id);
    
        $clinicDocuments = ClinicDocument::where('patient_id', $patient_id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return $item->created_at->format('d-m-Y H:i:s');
            });
    
        $data = [
            'patient_id' => $patient_id,
            'patient' => $patient,
            'clinicDocuments' => $clinicDocuments,
        ];
    
        return view('clinic_document.patient_clinic_document', $data);
    }
    
    

    public function update(Request $request){

        $record_id = $request->record_id;
        //dd($record_id);
        try {
            $cd = DB::table('clinic_documents')
                    ->where('id', $record_id)
                    ->update([
                        'sysmptoms' => $request->sysmptoms,
                        'clinic_exams' => $request->clinic_exams,
                        'treatment_plans' => $request->treatment_plans,
                        'direct_question' => $request->direct_question,

                        'hypothese_diagnostic' => $request->hypothese_diagnostic,
                        'diagnostic_retenu' => $request->diagnostic_retenu,
                        'suivi' => $request->suivi,
                    ]);

            return back()->with("message", "La documentation a été modifié avec succès");
        } catch (QueryException $e) {
            return back()->with("error", "Une erreur s'est produite lors de la création de la documentation : " . $e->getMessage());
        }
    }


    public function printing_patient_document(Request $request){
        $record_id = $request->id;
        $cd = ClinicDocument::find($record_id);
    
        if (!$cd) {
            return back()->with("message", "Document non trouvée");
        }
    
        $patient = Patient::find($cd->patient_id);
    
        if (!$patient) {
            return back()->with("message", "Patient non trouvé");
        }

        $pdfOptions = new Options();

        $pdfOptions->set('isRemoteEnabled', true);

        $pdf = new Dompdf($pdfOptions);

        $view = view('pdf.patient_clinic_document', compact('cd', 'patient'));

        $pdf->loadHtml($view->render());

        $pdf->setPaper('A4', 'portrait');

        $pdf->render();

        $fileName = 'dossier_' . Carbon::now()->format('Ymd_His') . '.pdf';

        Storage::disk('public')->put($fileName, $pdf->output());

        $downloadLink = asset('storage/' . $fileName);
        return redirect($downloadLink);
    }
    
    
}
