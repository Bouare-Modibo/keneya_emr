<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Admission;
use Carbon\Carbon;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Bill_temp;

class AdmissionController extends Controller{
    
    public function index(Request $request, $id){
        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);

        $admissions = DB::table('admissions')
                    ->join('users', 'users.id', '=', 'admissions.user_id')
                    ->select('admissions.*', 'users.name as ad_by')
                    ->where('admissions.patient_id', '=', $patient_id) 
                    ->latest()
                    ->paginate(10);

        $data = [
            'patient_id'=> $patient_id,
            'patient'=> $patient,  
            'admissions'=> $admissions,  
        ];
        return view('admissions.index', $data);
    }

    public function create(Request $request){
      
        $patient_id = $request->patient_id;
        $days = $request->ad_days;
        $note = $request->ad_coment;

        $admission = Admission::create([
            'patient_id' => $patient_id,
            'user_id' =>  $request->user()->id,
            'admission_days' => $days,
            'admission_note' => $note,
        ]);


        if ($admission) {
            return back()->with("message", "Hospitalisation a été validé avec succès");
        } else {
            return back()->with("error", "Hospitalisation non validé");
        }
    }

    public function create_undo(Request $request) {
        $add_id = $request->record_id;
        $discharge_note = $request->dis_coment;
        $user_id = $request->user()->id;
    
        DB::beginTransaction();
    
        try {

            $admission = Admission::find($add_id);
            if (!$admission) {
                return back()->with("error", "Admission non trouvée");
            }
    
            $service = Service::where('name', 'Hospitalisation')->first();
            if (!$service) {
                return back()->with("error", "Service 'Hospitalisation' non trouvé");
            }
    
            $patient = Patient::find($admission->patient_id);
            if (!$patient) {
                return back()->with("error", "Patient non trouvé");
            }
    
            $paymentMethod = $patient->payment_method;
            $servicePrice = $this->getServicePrice($service, $paymentMethod);
            if ($servicePrice === null) {
                return back()->with("error", "Prix du service non trouvé pour le mode de paiement spécifié");
            }
    
            $admissionDate = \Carbon\Carbon::parse($admission->created_at)->startOfDay();
            $dischargeDate = now()->endOfDay();
            $days = $admissionDate->diffInDays($dischargeDate) + 1;
    
            $totalPrice = $days * $servicePrice;
            $admission->update([
                'status' => 'discharged',
                'discharge_date' => $dischargeDate,
                'discharge_note' => $discharge_note,
                'discharged_by' => $user_id,
            ]);
    
            DB::table('bill_temps')
                ->where('patient_id', $admission->patient_id)
                ->update([
                    'created_at' => now(),
                ]);
    
            Bill::create([
                'service_id' => $service->id,
                'patient_id' => $admission->patient_id,
                'user_id' => $user_id,
                'price' => $totalPrice,
                'pay_status' => 0,
                'delete_status' => 0,
                'payment_method' => $paymentMethod,
            ]);
    
            DB::commit();
    
            return back()->with("message", "Liberation a été validé avec succès. Le patient est prié de payer à la caisse.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with("error", "Liberation non validé");
        }
    }
    
    private function getServicePrice($service, $payment_method) {
        $paymentType = $service->paymentTypes->firstWhere('name', $payment_method);
        return $paymentType ? $paymentType->pivot->price : null;
    }    
    
    
    public function all_admitted(Request $request){

        $admissions = DB::table('admissions')
                    ->join('users', 'users.id', '=', 'admissions.user_id')
                    ->join('patients', 'patients.id', '=', 'admissions.patient_id')
                    ->select('admissions.*', 'users.name as ad_by', 'patients.fname', 'patients.lname', 'patients.id as patient_id', 'patients.patient_no')
                    ->where('admissions.status', '=', 'admitted') 
                    ->latest()
                    ->paginate(10);
        //dd($admissions);
        $data = [  
            'admissions'=> $admissions,  
        ];
        return view('admissions.patients_on_ad', $data);
    }

    public function all_discharged(Request $request){

        $admissions = DB::table('admissions')
                    ->join('users', 'users.id', '=', 'admissions.user_id')
                    ->join('patients', 'patients.id', '=', 'admissions.patient_id')
                    ->select('admissions.*', 'users.name as ad_by', 'patients.fname', 'patients.lname', 'patients.id as patient_id', 'patients.patient_no')
                    ->where('admissions.status', '=', 'discharged') 
                    ->latest()
                    ->paginate(10);
        //dd($admissions);
        $data = [  
            'admissions'=> $admissions,  
        ];
        return view('admissions.discharged_patients', $data);
    }

    public function get_dis_note(Request $request){
        $record_id = $request->id;
        $admission = Admission::find($record_id);
        
        if ($admission->discharge_note === null) {
            $note = "";
        } else {
            $note = $admission->discharge_note;
        }

        return response()->json($note);
    }

    public function get_ad_note(Request $request){
        $record_id = $request->id;
        $admission = Admission::find($record_id);
        if ($admission->admission_note === null) {
            $note = "";
        } else {
            $note = $admission->admission_note;
        }

        return response()->json($note);
    }

}
