<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Bill_temp;
use App\Models\Service_category;
use App\Models\Assigned_patient;
use Carbon\Carbon;

class PatientController extends Controller{


    public function __construct(){
      $this->middleware(['auth']);
    }

    public function patient_number(){

      $number = "MBEMR0000";
      $patients = Patient::All();
      if(!$patients->count()){
        $number = $number . "1";
        return $number;
      }else{
        $last_p = Patient::get()->last();
        $current_id = $last_p["id"] + 1;
        $number = $number . $current_id;
        return $number;
      }
    }

    public function calculateAge($dob){
      $now = Carbon::now();
      $diff = $now->diffInYears(Carbon::parse($dob));
      return $diff;
    }
    

    public function index(Request $request){

      $search_value = $request->search_value;
      $query = Patient::query();
      
      // Check if search value is provided
      if ($search_value) {
          $search_words = explode(' ', $search_value);
      
          foreach ($search_words as $word) {
              $query->orWhere('fname', 'like', '%' . $word . '%')
                  ->orWhere('lname', 'like', '%' . $word . '%')
                  ->orWhere('patient_no', 'like', '%' . $word . '%');
          }
      }
      
      $patients = $query->latest()->paginate(10);
      
      $data = [
          'cuser' => $request->user(),
          'patients' => $patients,
          'search_value' => $search_value,
      ];
      
      return view('patient.index', $data);
    }


    public function deletepatient(Request $request){
      
      $patient_id = $request->patient_id;
      $patient = Patient::find($patient_id)->delete();
      
      if ($patient) {
          return response()->json(['status' => 'success']);
      } else {
          return response()->json(['status' => 'failed']);
      }

    }

    /*
    public function pagination(Request $request){
      
      $patients = Patient::latest()->paginate(5);   
      return view('index2', compact('pagination_patients'))->render();

    }

    public function searchpatient(Request $request){
      
      $patient_id = $request->patient_id;
      $patients = Patient::where('fname', 'like', '%'.$request->search_string.'%')
                           ->orWhere('lname', 'like', '%'.$request->search_string.'%')
                           ->orWhere('number', 'like', '%'.$request->search_string.'%')
                           ->orWhere('patient_no', 'like', '%'.$request->search_string.'%')
                           ->paginate(5);
      
      if ($patients->count() >= 1) {
          //return response()->json(['status' => 'success']);
      } else {
          return response()->json(['status' => 'rien_trouvé']);
      }
      
    } */

    public function patient_create(Request $request){
      $age = $this->calculateAge($request->dateofb);
      if($request->payment_method == "Liquide"){
       
        $patient = Patient::create([
                  'fname' => $request->fname,
                  'lname' =>  $request->lname,
                  'number' => $request->number,
                  'payment_method' => $request->payment_method,
                  'email' => $request->email,
                  'address' => $request->address,
                  'assign_status' => "0",
                  'urgent_name' => $request->urgent_name,
                  'urgent_number' => $request->urgent_name,
                  'patient_no' => '',
                  'gender' => $request->gender,   
                  'insurance_type' => "NONE",
                  'insurance_cardno' => "NONE",
                  'date_ob' => $request->dateofb,
                  'age' => $age,
                ]);
      }else{
        $patient = Patient::create([
                  'fname' => $request->fname,
                  'lname' =>  $request->lname,
                  'number' => $request->number,
                  'payment_method' => $request->payment_method,
                  'email' => $request->email,
                  'address' => $request->address,
                  'assign_status' => "0",
                  'urgent_name' => $request->urgent_name,
                  'urgent_number' => $request->urgent_name,
                  'patient_no' => '',
                  'gender' => $request->gender,   
                  'insurance_type' => $request->insurance_type,
                  'insurance_cardno' => $request->card_number,
                  'date_ob' => $request->dateofb,
                  'age' => $age,
                ]);
        }

        $patient->save();
        $nextId = $patient->id;
        $concatenatedValue = "MBEMR" . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        $patient->patient_no = $concatenatedValue;
        $patient->save();        
     
      if ($patient) { 
        return back()->with("message", "Le patient a été créé avec succès");
      } else {
        return back()->with("error", "Erreur veuillez contacter le fournisseur");
      }
    }

    public function patient_show(Request $request){
        $id = $request->id;
      
        $patient = Patient::find($id);
        return response()->json($patient);
    }

    public function patient_edit(Request $request){
        $id = $request->id;
      
        $patient = Patient::find($id);
        return response()->json($patient);
    }

    public function patient_update(Request $request){

      $affected = DB::table('patients')
                ->where('id', $request->patient_id)
                ->update([
                  'fname' => $request->fname,
                  'lname' =>  $request->lname,
                  'number' => $request->number,
                  'payment_method' => $request->pay_type,
                  'email' => $request->email,
                  'address' => $request->address,
                  'urgent_name' => $request->urgent_name,
                  'urgent_number' => $request->urgent_name,
                  'gender' => $request->gender,
                  'date_ob' => $request->dateofb,
                ]);

      return back()->with("message", "Le patient a été modifié avec succès");
    }


    public function assign_patient_form(Request $request){
        $id = $request->id;
        $patient = Patient::find($request->id);
        $pp_pay_type = $patient["payment_method"];
        
        $data = [
          'cuser'=> $request->user(),
          'patient_id' => $request->id,
          'p_pay_type' => $pp_pay_type,
          // 'service_list' => Service::all(),
          'service_list' => Service::where('service_cat_id', 1)->get(),
        ];
        return response()->json($data);
    }

  public function assign_patient(Request $request){
      $patient_id = $request->patient_id;
      $user_id = $request->user()->id;
      $payment_method = $request->pay_type;
      $service_id = $request->assign_patient_consultation;
      //$patient = Patient::find($request->id);
      $service_itself = Service::find($service_id);
      //dd($service_itself);

      if (Bill_temp::where('patient_id', $patient_id )->exists()) {
        // if patient exist in bill temps table
          //dd("Yes E");
          if($payment_method == "Liquide"){
            $service_price = $service_itself["price"];
            DB::transaction(function () use ($service_id, $patient_id, $user_id, $service_price) {
                Bill::create([
                  'service_id' => $service_id,
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'price' => $service_price,
                  'pay_status' => 0,
                  'delete_status' => 0,
                  'payment_method' => "Liquide",
                ]);

                Assigned_patient::create([
                  'service_id' => $service_id,
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'to_nurse' => '1',
                  'status' => '0',
                  'seen_status' => '0',
                ]);
            });
            
          }else{
            $service_price = $service_itself["insurance"];
            DB::transaction(function () use ($service_id, $patient_id, $user_id, $service_price) {
                Bill::create([
                  'service_id' => $service_id,
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'price' => $service_price,
                  'pay_status' => 1,
                  'delete_status' => 0,
                  'payment_method' => "Assurance",
                ]);

                Assigned_patient::create([
                  'service_id' => $service_id,
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'to_nurse' => '1',
                  'status' => '1',
                  'seen_status' => '0',
                ]);
            });
          }

              $bill_temp = DB::table('bill_temps')
                ->where('patient_id', $patient_id)
                ->update([
                  'created_at' => date('Y-m-d H:i:s'),
              ]);

      }else{

          //dd("No E");
          //$dd = date('Y-m-d H:i:s');
          //dd($dd);
          if($payment_method == "Liquide"){
            $service_price = $service_itself["price"];
    
            DB::transaction(function () use ($service_id, $patient_id, $user_id, $service_price) {
              Bill::create([
                'service_id' => $service_id,
                'patient_id' =>  $patient_id,
                'user_id' => $user_id,
                'price' => $service_price,
                'pay_status' => 0,
                'delete_status' => 0,
                'payment_method' => "Liquide",
              ]);
      
              Bill_temp::create([
                'patient_id' =>  $patient_id,
                'user_id' => $user_id,
                'status' => 0, // pay status
              ]);

              Assigned_patient::create([
                'service_id' => $service_id,
                'patient_id' =>  $patient_id,
                'user_id' => $user_id,
                'to_nurse' => '1',
                'status' => '0',
                'seen_status' => '0',
              ]);
            });
    
          }else{
            $service_price = $service_itself["insurance"];
            DB::transaction(function () use ($service_id, $patient_id, $user_id, $service_price) {
                Bill::create([
                  'service_id' => $service_id,
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'price' => $service_price,
                  'pay_status' => 1,
                  'delete_status' => 0,
                  'payment_method' => "Assurance",
                ]);
        
                Bill_temp::create([
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'status' => 1, // pay status
                ]);

                Assigned_patient::create([
                  'service_id' => $service_id,
                  'patient_id' =>  $patient_id,
                  'user_id' => $user_id,
                  'to_nurse' => '1',
                  'status' => '1',
                  'seen_status' => '0',
                ]);
            });

          }
      }
      
      $affected = DB::table('patients')
        ->where('id', $patient_id)
        ->update([
          'assign_status' => 1,
      ]);

      return back()->with("message", "Le patient a été attribué avec succès");
  }


  public function test(Request $request){

      $data = [
        'cuser'=> $request->user(),
        'patients'=> Patient::latest()->get(),
      ];
      return view('test', $data);
  }

  public function testshow(Request $request){
    $id = $request->id;
  
    $patient = Patient::find($id);
    dd($patient);
    $data = [
      'cuser'=> $request->user(),
      'patients'=> $patient,
    ];

    
    return view('show', $data);

  }

  public function addpatient(Request $request){
    $patient_no = $this->patient_number();
    //dd($patient_no);

    $request->validate(
      [
          'fname' => 'required',
          'lname' => 'required',
      ],
      [
          'fname.required' => 'Le prénom est obligatoire',
          'lname.required' => 'Le nom est obligatoire'
      ]
    );
    $fname = $request->fname;
    $lname = $request->lname;
    //dd($fname);

    $patient = Patient::create([
                  'fname' => $fname,
                  'lname' =>  $lname,
                  'number' => 'try_ajax',
                  'payment_method' => 'try_ajax',
                  'email' => 'try_ajax@g',
                  'address' => 'try_ajax',
                  'assign_status' => "0",
                  'urgent_name' => 'try_ajax',
                  'urgent_number' => 'try_ajax',
                  'patient_no' => $patient_no,
                  'gender' => 'try_ajax',
                  'insurance_type' => 'try_ajax',
                  'insurance_cardno' => 'try_ajax',
                ]);

    if ($patient) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'failed']);
    }
  }

  public function search_name(Request $request){
      $search_value = $request->search_value;
      $search_words = explode(' ', $search_value);
      
      $query = Patient::query();
      
      foreach ($search_words as $word) {
        $query->orWhere('fname', 'like', '%' . $word . '%')
                ->orWhere('lname', 'like', '%' . $word . '%')
                ->orWhere('patient_no', 'like', '%' . $word . '%');
      }
      
      $patients = $query->paginate(1);

      $data = [
          'cuser' => $request->user(),
          'patients' => $patients,
          'search_value' => $search_value,
      ];
      
      return view('patient.index_s', $data);
  }


}
