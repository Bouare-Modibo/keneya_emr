<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\VitalSign;
use Illuminate\Support\Facades\DB;

class eFolderController extends Controller{
    
    public function open_efolder(Request $request){
        $patient_id = $request->patient_id;
        $patient = Patient::findOrFail($patient_id);
        $last_vitals = $patient->vital_signs()->latest()->first();

        //dd($patient);
        $data = [
            'patient_id'=> $patient_id,
            'patient'=> $patient,
            'last_vitals'=> $last_vitals,
        ];
        return view('efolder.index', $data);
    }

    public function get_patient_vitals2(Request $request, $id){
        $patient_id = $id;
        $patient = Patient::findOrFail(5);
        $last_vitals = $patient->vital_signs()->latest()->first();

        //dd($patient);
        $data = [
            'patient_id'=> $patient_id,
            'last_vitals'=> $last_vitals,
        ];
        return view('efolder.index', $data);
    }

    public function get_patient_vitals(Request $request, $id){
        $patient_id = $id;
        $vitals = DB::table('vital_signs')
                    ->join('patients', 'patients.id', '=', 'vital_signs.patient_id')
                    ->join('users', 'users.id','=','vital_signs.user_id')
                    ->select('vital_signs.*', 'users.name as nurse_name', 'patients.fname', 'patients.lname', 'patients.id as patient_id')
                    ->where('vital_signs.patient_id', '=', $patient_id) 
                    ->latest()
                    ->paginate(10);

        // dd($vitals);

        if ($vitals->isEmpty()) {
            $patient = Patient::findOrFail($patient_id);
            $data = [
                'patient_id'=> $patient_id,
                'patient'=> $patient,
            ];
        } else {
            $data = [
                'patient_id'=> $patient_id,
                'vitals'=> $vitals,
            ];
        }

        return view('efolder.patient_vitals', $data);
      }
}
