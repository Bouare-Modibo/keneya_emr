<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;

use Illuminate\Http\Request;

class AppointmentController extends Controller{
    
    public function all_appt_rec(Request $request){

        $appts = DB::table('appointments')
                    ->join('patients', 'patients.id', '=', 'appointments.patient_id')
                    ->join('users', 'users.id','=','appointments.doc_id')
                    ->select('appointments.*', 'users.name as doc_name', 'patients.fname', 'patients.lname', 
                    'patients.patient_no', 'patients.fname', 'patients.lname', 'patients.patient_no', 'patients.id as pid')
                    ->latest()
                    ->paginate(10);
       // dd($appts);
        $data = [
          'cuser'=> $request->user(),
          'appts'=> $appts,
        ];
        return view('patient.all_appointments', $data);
    }

    public function add_appt(Request $request){

        try {
              $appt = Appointment::create([
                        'description' => $request->desc,
                        'date' => $request->date,
                        'app_time' =>  $request->time,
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

    public function update_appt_rec(Request $request){
        $appt_id = $request->appt_id;

        try {
              $appt = DB::table('appointments')
                        ->where('id', $appt_id)
                        ->update([
                          'doc_id' => $request->doc_id,
                          'description' => $request->desc,
                          'date' => $request->date,
                          'app_time' =>  $request->time,
                        ]);
            return back()->with("message", "Le rendez-vous a été modifié");

        } catch (Exception $e) {
            return back()->with("error", "Erreur veuillez contacter le fournisseur");
        }
    }
}
