<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Assigned_patient;
use App\Models\Assigned_patient_doctor;
use App\Models\Appointment;
use App\Models\VitalSign;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AssignedPatientController extends Controller{
    
    public function index(Request $request){
      
        $search_value = $request->search_value;
    
        $query = DB::table('assigned_patients')
                    ->join('patients', 'patients.id', '=', 'assigned_patients.patient_id')
                    ->join('services', 'services.id', '=', 'assigned_patients.service_id')
                    ->select('patients.*', 'services.name as service_name', 'assigned_patients.created_at as datee', 'assigned_patients.doc_name as son_docteur', 'assigned_patients.id as record_id')
                    ->where('assigned_patients.status', '=', true)
                    ->orderBy('datee', 'desc')
                    ->latest();
    
        if ($search_value) {
            $query->where(function ($q) use ($search_value) {
                $q->where('patients.patient_no', 'LIKE', "%{$search_value}%")
                  ->orWhere('patients.fname', 'LIKE', "%{$search_value}%")
                  ->orWhere('patients.lname', 'LIKE', "%{$search_value}%");
            });
        }
    
        $patients = $query->paginate(10);
    
        $patientIdsWithVitalSigns = VitalSign::whereDate('created_at', today())
                                            ->pluck('patient_id')
                                            ->unique()
                                            ->toArray();
    
        $myAssignePatients = array();
    
        foreach ($patients as $record) {
            $newRecord = [
                'c1' => $record->id,
                'c2' => $record->patient_no,
                'c3' => $record->fname . " " . $record->lname,
                'c4' => $record->service_name,
                'c5' => $record->datee,
                'c6' => $record->son_docteur,
                'c7' => $record->payment_method,
                'c8' => $record->record_id,
                'yes_no' => in_array($record->id, $patientIdsWithVitalSigns) ? 'yes' : 'no'
            ];
            $myAssignePatients[] = $newRecord;
        }
    
        $data = [
            'cuser' => $request->user(),
            'patients' => $myAssignePatients,
            'patientss' => $patients,
            'search_value' => $search_value,
        ];
    
        return view('assigned_patients.index', $data);
    }

 
    public function create_sv(Request $request){
        $vital = VitalSign::create([
                  'pulse' => $request->pulse,
                  'respiratory_rate' => $request->respiratory_rate,
                  'temperature' => $request->temperature,
                  'weight' => $request->poid,
                  'blood_pressure' => $request->blood_pressure,
                  'saturation' => $request->saturation,
                  'complain' => $request->vs_complain,
                  'patient_id' => $request->patient_id,
                  'user_id' => $request->user()->id,
                ]);
        

        if ($vital) { 
          return back()->with("message", "Les signes vitaux ont été créé avec succès");
        } else {
          return back()->with("error", "Erreur veuillez contacter le fournisseur");
        }
    }


    public function get_sv(Request $request){

      $vitals = DB::table('vital_signs')
                  ->join('patients', 'patients.id', '=', 'vital_signs.patient_id')
                  ->join('users', 'users.id','=','vital_signs.user_id')
                  ->select('vital_signs.*', 'users.name as nurse_name', 'patients.fname', 'patients.lname', 'patients.patient_no')
                  ->latest()
                  ->paginate(10);
      //dd($vitals);
      $data = [
        'cuser'=> $request->user(),
        'vitals'=> $vitals,
      ];
      return view('assigned_patients.nurses_vital_signes', $data);
    }

    public function update_sv(Request $request){
      $vital_id = $request->vs_id;
      $vital = DB::table('vital_signs')
                ->where('id', $vital_id)
                ->update([
                  'pulse' => $request->pulse,
                  'respiratory_rate' => $request->respiratory_rate,
                  'temperature' => $request->temperature,
                  'weight' => $request->poid,
                  'blood_pressure' => $request->blood_pressure,
                  'saturation' => $request->saturation,
                  'complain' => $request->vs_complain,
                  'user_id' => $request->user()->id,
                ]);

      if ($vital) { 
        return back()->with("message", "Les signes vitaux ont été modifié avec succès");
      } else {
        return back()->with("error", "Erreur veuillez contacter le fournisseur");
      }
    }

    public function assign_patient_doc1(Request $request){
        $doctors = User::where('role_id', 2)->get();
        
        $data = [
          'cuser'=> $request->user(),
          'doc_list' => $doctors,
        ];
        return response()->json($data);
    }

    public function assign_patient_doc1_validate(Request $request){
        $doc_id = $request->assign_to_doc;
        $record_id = $request->record_id;
        $patient_id = $request->patient_id;
        //dd($record_itself = Assigned_patient::find($record_id));

        $doctor_himself = User::findOrFail($doc_id);
        $nurse_self = User::findOrFail($request->user()->id);
        $record_itself = Assigned_patient::findOrFail($record_id);

      
      try {
            $affected = DB::table('assigned_patients')
                        ->where('id', $record_id)
                        //->where('patient_id', $patient_id)   
                        ->update([
                          'to_doctor' => 1,
                          'doc_id' =>  $doc_id,
                          'doc_name' =>  $doctor_himself->name,       
                          'nurse_name' =>  $nurse_self->name,
                        ]);
                        
            $AssignePatients_doctor = Assigned_patient_doctor::create([
                        'service_id' => $record_itself->service_id,
                        'patient_id' =>  $record_itself->patient_id,
                        'user_id' => $nurse_self->id,
                        'to_doctor' => true,
                        'seen_status' => '0',
                        'nurse_name' =>  $nurse_self->name,
                        'doc_id' =>   $doc_id,
                  ]);

              return back()->with("message", "Le patient a été attribué au docteur avec succès");
            } catch (Exception $e) {
                return back()->with("error", "Erreur veuillez contacter le fournisseur");
            }
    }

    public function index_doc(Request $request){
      
        $search_value = $request->search_value;
        $doc_id = $request->user()->id;
    
        $query = DB::table('assigned_patient_doctors')
                    ->join('patients', 'patients.id', '=', 'assigned_patient_doctors.patient_id')
                    ->join('services', 'services.id', '=', 'assigned_patient_doctors.service_id')
                    ->select('patients.*', 'services.name as service_name', 'assigned_patient_doctors.created_at as datee', 'assigned_patient_doctors.nurse_name as son_nurse', 
                    'assigned_patient_doctors.seen_status', 'assigned_patient_doctors.id as drecord_id', 'assigned_patient_doctors.doc_id')
                    ->where('assigned_patient_doctors.to_doctor', '=', true) 
                    ->where('assigned_patient_doctors.doc_id', $doc_id)
                    ->orderBy('datee', 'desc')
                    ->latest();
    
        if ($search_value) {
            $query->where(function ($q) use ($search_value) {
                $q->where('patients.patient_no', 'LIKE', "%{$search_value}%")
                  ->orWhere('patients.fname', 'LIKE', "%{$search_value}%")
                  ->orWhere('patients.lname', 'LIKE', "%{$search_value}%");
            });
        }
    
        $patients = $query->paginate(10);
    
        $data = [
            'cuser' => $request->user(),
            'patients' => $patients,
            'search_value' => $search_value,
        ];
    
        return view('assigned_patients.index_doc', $data);
    }
    

    public function change_seen_status(Request $request, $id){
        $record_itself = Assigned_patient_doctor::findOrFail($id);
        $record_itself->seen_status = !$record_itself->seen_status;
        $record_itself->save();
        return back();
    }

    public function booking_appt(Request $request){
        $request->validate(
          [
              'date' => 'required',
              'patient_id' => 'required',
              'doc_id' => 'required',
          ],
          [
              'apptdate.required' => 'La date est obligatoire',
              'patient_id.required' => 'Ce champ est obligatoire',
              'doc_id.required' => 'Ce champ est obligatoire'
          ]
        );

        try {
              $appt = Appointment::create([
                        'description' => $request->desc ?? null,
                        'date' => $request->date,
                        'app_time' =>  $request->time ?? null,
                        'patient_id' => $request->patient_id,
                        'doc_id' =>  $request->doc_id,
                        'status' => '1', 
                  ]);
            return back()->with("message", "Le rendez-vous a été validé");

        } catch (Exception $e) {
            return back()->with("error", "Erreur veuillez contacter le fournisseur");
        }
    }
    
    public function my_appt(Request $request){

        $appts = DB::table('appointments')
                    ->join('patients', 'patients.id', '=', 'appointments.patient_id')
                    ->join('users', 'users.id','=','appointments.doc_id')
                    ->select('appointments.*', 'users.name as doc_name', 'patients.fname', 'patients.lname', 
                    'patients.patient_no', 'patients.fname', 'patients.lname', 'patients.patient_no')
                    ->where('appointments.doc_id', '=', $request->user()->id) 
                    ->latest()
                    ->paginate(10);
       // dd($appts);
        $data = [
          'cuser'=> $request->user(),
          'appts'=> $appts,
        ];
        return view('assigned_patients.my_appointments', $data);
    }

    public function update_appt(Request $request){
        $appt_id = $request->appt_id;

        try {
              $appt = DB::table('appointments')
                        ->where('id', $appt_id)
                        ->update([
                          'description' => $request->desc,
                          'date' => $request->date,
                          'app_time' =>  $request->time,
                        ]);
            return back()->with("message", "Le rendez-vous a été modifié");

        } catch (Exception $e) {
            return back()->with("error", "Erreur veuillez contacter le fournisseur");
        }
    }

    public function delete_appt(Request $request){
      
        $sappt_id = $request->id;
        try {
          $appt_self = Appointment::find($sappt_id)->delete();
          return response()->json(['status' => 'success']);
        } catch (Exception $e) {
          return response()->json(['status' => 'failed']);
        } 
    }

    public function doctor_consultation(Request $request, $id){

        $doc_id = $id;
        $doc_self = User::find($doc_id);

        if (!$doc_self) {
          return back()->with("error", "Praticien non trouvé");
      }
    
        $date1 = $request->date1;
        $date2 = $request->date2;

        if (!empty($date1) && !empty($date2)) {
            $start = Carbon::parse($date1)->startOfDay();
            $end = Carbon::parse($date2)->endOfDay();
        } else {
            $start = Carbon::now()->startOfDay();
            $end = Carbon::now()->endOfDay();
        }
    
        $query = DB::table('assigned_patient_doctors')
            ->join('patients', 'patients.id', '=', 'assigned_patient_doctors.patient_id')
            ->join('services', 'services.id', '=', 'assigned_patient_doctors.service_id')
            ->select(
                'patients.*',
                'services.name as service_name',
                'assigned_patient_doctors.created_at as datee',
                'assigned_patient_doctors.seen_status',
                'assigned_patient_doctors.id as drecord_id'
            )
            ->where('assigned_patient_doctors.to_doctor', '=', true)
            ->where('assigned_patient_doctors.doc_id', $doc_id);
    
        $query->whereBetween('assigned_patient_doctors.created_at', [$start, $end]);
    
        $patients = $query->orderBy('datee', 'desc')->paginate(10);
    
        // Count total patients within the same query conditions
        $totalPatients = (clone $query)->count();
    
        $data = [
            'cuser' => $request->user(),
            'patients' => $patients,
            'doc_self' => $doc_self,
            'totalPatients' => $totalPatients,
            'date1' => $start,
            'date2' => $end,
        ];
    
        return view('reports.doctor_consultation', $data);
    }
    

}
