<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Bill_temp;
use App\Models\LabRequest;
use App\Models\LabTemp;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;

class LabRequestController extends Controller{


    public function index(Request $request){

        $labss = DB::table('lab_temps')
                 ->join('patients', 'lab_temps.patient_id', '=', 'patients.id')
                 ->select('patients.lname', 'patients.fname', 'patients.patient_no', 'patients.payment_method', 'patients.id', 'lab_temps.created_at')
                 ->orderBy('created_at', 'desc')
                 ->get();
        $data = [
          'labs'=> $labss,
        ];

        return view('labrequests.index', $data);
    } 
    
    public function patient_labrequests(Request $request, $id){
        
        $patient_id = $id;
        $patient = Patient::findOrFail($patient_id);
    
        $labs = DB::table('lab_requests')
            ->join('patients', 'lab_requests.patient_id', '=', 'patients.id')
            ->join('services', 'lab_requests.service_id', '=', 'services.id')
            ->join('users', 'lab_requests.user_id', '=', 'users.id')
            ->leftJoin('lab_results', 'lab_requests.id', '=', 'lab_results.lab_request_id')
            ->select('services.name', 'patients.id as patient_id', 'lab_requests.created_at',
                'lab_requests.id as lab_id', 'lab_requests.upload_status', 'lab_requests.status', 'users.name as doc_name', 'lab_results.file_path')
            ->where('lab_requests.patient_id', '=', $patient_id)
            ->where('lab_requests.delete_status', '=', 0)
            ->orderBy('lab_requests.created_at', 'desc')
            ->paginate(10);
            
        $data = [
            'patient_id' => $patient_id,
            'patient' => $patient,
            'labs' => $labs,
        ];
        
        return view('labrequests.patient_labrequests', $data);
    }
    

    public function getlabservices(Request $request){

        $id = $request->id;
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }
    
        $pp_pay_type = $patient->payment_method;

        $services = Service::where('service_cat_id', 2)
                    ->with(['paymentTypes' => function($query) use ($pp_pay_type) {
                        $query->where('name', $pp_pay_type);
                    }])
                    ->get(); 
        // Map services to include only relevant pricing
        $service_list = $services->map(function($service) use ($pp_pay_type) {
            $price = $service->paymentTypes->first()->pivot->price ?? 0;
            return [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $price
            ];
        });
        
        $data = [
          'cuser'=> $request->user(),
          'patient_id' => $id,
          'p_pay_type' => $pp_pay_type,
          'service_list' =>  $service_list,
        ];
        return response()->json($data);

    }

    public function insertlabs(Request $request) {
        try {
            $patient_id = $request->patient_id;
            $patient = Patient::find($patient_id);
    
            if (!$patient) {
                return back()->with("error", "Patient non trouvé");
            }
    
            $pp_pay_type = $patient->payment_method;
            $user_id = $request->user()->id;
            $labIds = $request->input('lab_id', []);
    
            foreach ($labIds as $service_id) {
                $service = Service::find($service_id);
                if (!$service) {
                    return back()->with("error", "Service non trouvé");
                }
    
                $service_price = $this->getServicePrice($service, $pp_pay_type);
                if ($service_price === false) {
                    return back()->with("error", "Prix du service non trouvé pour ce type de paiement");
                }
    
                DB::transaction(function () use ($service_id, $patient_id, $user_id, $pp_pay_type, $service_price) {

                    $bill = Bill::create([
                        'service_id' => $service_id,
                        'patient_id' => $patient_id,
                        'user_id' => $user_id,
                        'price' => $service_price,
                        'pay_status' => 0,
                        'delete_status' => 0,
                        'payment_method' => $pp_pay_type,
                    ]);
    
                    LabRequest::create([
                        'service_id' => $service_id,
                        'patient_id' => $patient_id,
                        'user_id' => $user_id,
                        'bill_id' => $bill->id,
                        'payment_method' => $pp_pay_type,
                        'status' => 0,
                        'delete_status' => 0,
                        'upload_status' => 0,
                        'pending_status' => 0,
                    ]);
    
                    DB::table('bill_temps')->updateOrInsert(
                        ['patient_id' => $patient_id],
                        ['created_at' => now()]
                    );
    
                    LabTemp::updateOrCreate(
                        ['patient_id' => $patient_id],
                        [
                            'user_id' => $user_id,
                            'status' => 0,
                            'created_at' => now()
                        ]
                    );
                });
            }
    
            return back()->with("message", "L'examen a été envoyé avec succès");
        } catch (\Exception $e) {
            return back()->with("error", "An error occurred while processing the request: " . $e->getMessage());
        }
    }      
    
    private function getServicePrice($service, $payment_method){
        $paymentType = $service->paymentTypes->firstWhere('name', $payment_method);
        if ($paymentType) {
            return $paymentType->pivot->price;
        }
        return false;
    }
    


    public function patient_labs_show(Request $request){

        $patient_id = $request->id;
    
        $labs = DB::table('lab_requests')
                ->join('patients', 'lab_requests.patient_id', '=', 'patients.id')
                ->join('services', 'lab_requests.service_id', '=', 'services.id')
                ->select('patients.lname', 'patients.fname', 'patients.payment_method', 'services.name',
                    'patients.id', 'lab_requests.created_at', 'lab_requests.id as lab_id', 
                     'lab_requests.upload_status')
                ->where('lab_requests.status', '=', 1)
                ->where('lab_requests.patient_id', '=', $patient_id)
                ->where('lab_requests.delete_status', '=', 0)
                ->whereDate('lab_requests.created_at', now()->toDateString())
                ->orderBy('created_at', 'desc')
                ->get();
    
        $patientName = DB::table('patients')
                        ->select('fname', 'lname')
                        ->where('id', '=', $patient_id)
                        ->first();
        
    
        return response()->json(['labs' => $labs, 'patientName' => $patientName]);

    }

    public function patient_labs_show_forapatient(Request $request){
        
        $patient_id = $request->id;
        $patient = Patient::findOrFail($patient_id);
        
        $labs = DB::table('lab_requests')
                    ->join('patients', 'lab_requests.patient_id', '=', 'patients.id')
                    ->join('services', 'lab_requests.service_id', '=', 'services.id')
                    ->leftJoin('lab_results', 'lab_requests.id', '=', 'lab_results.lab_request_id')
                    ->select(
                        'patients.patient_no',
                        'patients.payment_method',
                        'services.name',
                        'patients.id',
                        'lab_requests.created_at',
                        'lab_requests.id as lab_id',
                        'lab_requests.upload_status',
                        'lab_results.file_path'
                    )
                    ->where('lab_requests.status', '=', 1)
                    ->where('lab_requests.patient_id', '=', $patient_id)
                    ->where('lab_requests.delete_status', '=', 0)
                    ->orderBy('lab_requests.created_at', 'desc')
                    ->paginate(5);
            
        $data = [
            'patient_id' => $patient_id, 
            'patient' => $patient,
            'labs' => $labs,   
        ];
    
        return view('labrequests.labs_forapatient', $data);
    }    

    public function all_lab_requests(Request $request)
    {
        $labs = DB::table('lab_requests')
                ->join('patients', 'lab_requests.patient_id', '=', 'patients.id')
                ->join('services', 'lab_requests.service_id', '=', 'services.id')
                ->leftJoin('lab_results', 'lab_requests.id', '=', 'lab_results.lab_request_id')
                ->select('patients.patient_no', 'patients.payment_method', 'services.name', 'patients.fname',
                    'patients.lname', 'patients.id', 'lab_requests.created_at',
                    'lab_requests.id as lab_id', 'lab_requests.upload_status', 'lab_results.file_path')
                ->where('lab_requests.status', '=', 1)
                ->where('lab_requests.delete_status', '=', 0)
                ->orderBy('lab_requests.created_at', 'desc')
                ->paginate(15);
    
        $data = [
            'labs' => $labs,
        ];
    
        return view('labrequests.all_lab_requests', $data);
    }
    
    
}
