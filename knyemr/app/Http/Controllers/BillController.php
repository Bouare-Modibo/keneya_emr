<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Bill;
use Dompdf\Dompdf;
use Carbon\Carbon;
use App\Models\Bill_temp;
use App\Models\LabRequest;
use App\Models\Service_category;
use App\Models\Assigned_patient;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

class BillController extends Controller{

    public function __construct(){
        $this->middleware(['auth']);
    }
    
    public function index(Request $request){

        $billss = DB::table('bill_temps')
                 ->join('patients', 'bill_temps.patient_id', '=', 'patients.id')
                 ->select('patients.lname', 'patients.fname', 'patients.patient_no', 'patients.payment_method', 'patients.id', 'bill_temps.created_at')
                 ->orderBy('created_at', 'desc')
                 ->get();
        //dd($billss);
        $data = [
          'bills'=> $billss,
        ];

        return view('bill.index', $data);
    } 

    public function patient_bill_show(Request $request){

        $patient_id = $request->id;
    
        $billss = DB::table('bills')
                    ->join('patients', 'bills.patient_id', '=', 'patients.id')
                    ->join('services', 'bills.service_id', '=', 'services.id')
                    ->select('patients.lname', 'patients.fname', 'patients.payment_method', 'services.name', 
                    'bills.quantity', 'services.price', 'patients.id', 'bills.created_at', 'bills.id as bill_id', 
                    'services.corporate', 'services.insurance', 'bills.pay_status', 'bills.price as billsp')
                    ->where('bills.patient_id', '=', $patient_id)
                    ->where('bills.delete_status', '=', 0)
                    ->whereDate('bills.created_at', now()->toDateString())
                    ->orderBy('created_at', 'desc')
                    ->get();
    
        // Get the patient name from the patients table
        $patientName = DB::table('patients')
                        ->select('fname', 'lname')
                        ->where('id', '=', $patient_id)
                        ->first();
    
        // Calculate patient total based on payment method
        $patientTotal = $billss->sum(function ($bill) {
            if ($bill->payment_method == 'Liquide') {
                return $bill->billsp;
            } elseif ($bill->payment_method == 'Assurance') {
                return $bill->insurance;
            } elseif ($bill->payment_method == 'Corporate') {
                return $bill->corporate;
            } else {
                return 0;
            }
        });
    
        return response()->json(['billss' => $billss, 'patientTotal' => $patientTotal, 'patientName' => $patientName]);
    }
    
    

    public function previous_bills(Request $request){
        $patient_id = $request->id;
      
        $patient = Patient::find($patient_id);

        $bills = DB::table('bills')
            ->join('patients', 'bills.patient_id', '=', 'patients.id')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select('patients.lname', 'patients.fname', 'patients.payment_method', 'services.name', 'bills.quantity', 'patients.id', 'bills.created_at', 'bills.id as bill_id', 
            'bills.pay_status', 'bills.price as billsp', 'services.corporate', 'services.insurance',)
            ->where('bills.patient_id', '=', $patient_id)
            ->where('bills.delete_status', '=', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $data = [
            'cuser'=> $request->user(), 
            'patient'=> $patient, 
            'bills'=> $bills,
        ];
        return view('bill.previous_bills', $data);
    
    }

    public function bills_paid(Request $request) {

        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $query = DB::table('bills')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select('services.name', 'bills.quantity', 'bills.price', 'bills.created_at', 'bills.id as bill_id', 'bills.payment_method')
            ->where('services.service_cat_id', '=', 1)
            ->where('bills.delete_status', '=', 0)
            ->where('bills.pay_status', '=', 1);
    
        if (empty($date1) && empty($date2)) {
            $date1 = now()->startOfDay();
            $date2 = now()->endOfDay();

            $query->whereDate('bills.created_at', today());
        } else {
            if (!empty($date2)) {
                $query->whereBetween('bills.created_at', [$date1, Carbon::parse($date2)->addDay()->endOfDay()]);
            }
        }
    
        $billss = $query->get();
    
        $totalPrice = $billss->where('payment_method', 'Liquide')->sum('price');
        $totalInsurance = $billss->where('payment_method', '!=', 'Liquide')->sum('price');
        $billCount = $billss->count();

        $data = [
            'cuser'=> $request->user(), 
            'billss'=> $billss,
            'date1'=> $date1,
            'date2'=> $date2,
            'totalPrice'=> $totalPrice, 
            'totalInsurance'=> $totalInsurance,
            'billCount'=> $billCount,
        ];
    
        return view('bill.bills_paid', $data);
    } 


    public function revenu_lab(Request $request) {
        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $query = DB::table('bills')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select('services.name', 'bills.quantity', 'services.price', 'bills.created_at', 'bills.id as bill_id', 'services.corporate', 'services.insurance')
            ->where('services.service_cat_id', '=', 2)
            ->where('bills.delete_status', '=', 0)
            ->where('bills.pay_status', '=', 1);
    
        if (empty($date1) && empty($date2)) {
            $date1 = now()->startOfDay();
            $date2 = now()->endOfDay();

            $query->whereDate('bills.created_at', today());
        } else {
            if (!empty($date2)) {
                $query->whereBetween('bills.created_at', [$date1, Carbon::parse($date2)->addDay()->endOfDay()]);
            }
        }
    
        $billss = $query->get();
    
        $totalPrice = $billss->sum('price');
        $totalInsurance = $billss->sum('insurance');
        $billCount = $billss->count();

        $data = [
            'cuser'=> $request->user(), 
            'billss'=> $billss,
            'date1'=> $date1,
            'date2'=> $date2,
            'totalPrice'=> $totalPrice, 
            'totalInsurance'=> $totalInsurance,
            'billCount'=> $billCount,
        ];
    
        return view('bill.revenu_lab', $data);
    } 


    public function revenu_radio(Request $request) {
        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $query = DB::table('bills')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select('services.name', 'bills.quantity', 'services.price', 'bills.created_at', 'bills.id as bill_id', 'services.corporate', 'services.insurance')
            ->where('services.service_cat_id', '=', 2)
            ->where('bills.delete_status', '=', 0)
            ->where('bills.pay_status', '=', 1);
    
        if (empty($date1) && empty($date2)) {
            $date1 = now()->startOfDay();
            $date2 = now()->endOfDay();

            $query->whereDate('bills.created_at', today());
        } else {
            if (!empty($date2)) {
                $query->whereBetween('bills.created_at', [$date1, Carbon::parse($date2)->addDay()->endOfDay()]);
            }
        }
    
        $billss = $query->get();
    
        $totalPrice = $billss->sum('price');
        $totalInsurance = $billss->sum('insurance');
        $billCount = $billss->count();

        $data = [
            'cuser'=> $request->user(), 
            'billss'=> $billss,
            'date1'=> $date1,
            'date2'=> $date2,
            'totalPrice'=> $totalPrice, 
            'totalInsurance'=> $totalInsurance,
            'billCount'=> $billCount,
        ];
    
        return view('bill.revenu_radio', $data);
    } 
    

    // public function confirm_paiement(Request $request) {
    //     $bill_id = $request->billid;
    //     $bill_id = 44;
    //     try {
    //         DB::transaction(function () use ($bill_id) {
    //             $bill_itself = Bill::find($bill_id);
    
    //             if (!$bill_itself) {
    //                 throw new \Exception('Bill non trouvé');
    //             }
    
    //             $bill_itself->pay_status = 1;
    //             $bill_itself->save();

    //             $lab_request = LabRequest::where('bill_id', $bill_id)->first();
    
    //             if ($lab_request) {
    //                 $lab_request->status = 1;
    //                 $lab_request->save();
    //             }
    
    //             $patient_id = $bill_itself->patient_id;
    //             $service_id = $bill_itself->service_id;

    //             $bills = DB::table('bills')
    //                 ->join('patients', 'bills.patient_id', '=', 'patients.id')
    //                 ->join('services', 'bills.service_id', '=', 'services.id')
    //                 ->select('patients.lname', 'patients.fname', 'patients.payment_method', 'services.name', 'bills.quantity',
    //                          'services.price', 'patients.id', 'bills.created_at', 'bills.id as bill_id', 'services.corporate', 
    //                          'services.insurance', 'bills.pay_status', 'bills.price as billsp')
    //                 ->where('bills.patient_id', '=', $patient_id)
    //                 ->whereDate('bills.created_at', now()->toDateString())
    //                 ->where('bills.delete_status', '=', 0)
    //                 ->orderBy('bills.created_at', 'desc')
    //                 ->get();
                

    //             $assigned_patient = Assigned_patient::where('patient_id', $patient_id)
    //                                                  ->where('service_id', $service_id)
    //                                                  ->where('status', 0)
    //                                                  ->latest()
    //                                                  ->first();
    
    //             if ($assigned_patient) {
    //                 $assigned_patient->status = 1;
    //                 $assigned_patient->save();
    //             }

    //             if (count($bills) > 0) {
    //                 return response()->json([
    //                     'status' => 'success',
    //                     'bills' => $bills,
    //                 ]);                
    //             } else {
    //                 return response()->json([
    //                     'status' => 'success',
    //                     'message' => 'No bills found.',
    //                 ]);
    //             }
    //         });
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => 'failed',
    //             'message' => 'Failed to update payment status. Error: ' . $e->getMessage(),
    //         ]);
    //     }
    // }

    public function confirm_paiement(Request $request) {
        $bill_id = $request->billid;
        
        DB::transaction(function () use ($bill_id) {
            $bill_itself = Bill::find($bill_id);
            if (!$bill_itself) {
                throw new \Exception('Bill non trouvé');
            }
    
            $bill_itself->pay_status = 1;
            $bill_itself->save();
    
            $lab_request = LabRequest::where('bill_id', $bill_id)->first();
            if ($lab_request) {
                $lab_request->status = 1;
                $lab_request->save();
            }
    
            $patient_id = $bill_itself->patient_id;
            $service_id = $bill_itself->service_id;
    
            $assigned_patient = Assigned_patient::where('patient_id', $patient_id)
                                                 ->where('service_id', $service_id)
                                                 ->where('status', 0)
                                                 ->latest()
                                                 ->first();
            if ($assigned_patient) {
                $assigned_patient->status = 1;
                $assigned_patient->save();
            }
        });
    
        $bills = $this->getBillsForToday($bill_id);
    
        if (count($bills) > 0) {
            return response()->json([
                'status' => 'success',
                'bills' => $bills,
            ]);                
        } else {
            return response()->json([
                'status' => 'success',
                'message' => 'No bills found.',
            ]);
        }
    }
    
    private function getBillsForToday($bill_id) {
        $bill = Bill::find($bill_id);
        $patient_id = $bill->patient_id;
    
        return DB::table('bills')
            ->join('patients', 'bills.patient_id', '=', 'patients.id')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select('patients.lname', 'patients.fname', 'patients.payment_method', 'services.name', 'bills.quantity',
                     'services.price', 'patients.id', 'bills.created_at', 'bills.id as bill_id', 'services.corporate', 
                     'services.insurance', 'bills.pay_status', 'bills.price as billsp')
            ->where('bills.patient_id', '=', $patient_id)
            ->whereDate('bills.created_at', now()->toDateString())
            ->where('bills.delete_status', '=', 0)
            ->orderBy('bills.created_at', 'desc')
            ->get();
    }    
    

    public function confirm_paiement2(Request $request) {
        $bill_id = $request->billid;

        DB::transaction(function () use ($bill_id) {
            $bill_itself = Bill::find($bill_id);
            if (!$bill_itself) {
                throw new \Exception('Bill non trouvé');
            }

            $bill_itself->pay_status = 1;
            $bill_itself->save();

            $lab_request = LabRequest::where('bill_id', $bill_itself->id)->first();
    
            if ($lab_request) {
                $lab_request->status = 1;
                $lab_request->save();
            }
        });

        return response()->json([
            'status' => 'success',
        ]);
    }
    

    public function print_single_receipt(Request $request, Authenticatable $user){
        $patient_id = $request->patient_id;
        $bill_id = $request->bill_id;
    
        $bill = Bill::with(['patient', 'service'])
                    ->where('patient_id', $patient_id)
                    ->where('id', $bill_id)
                    ->where('delete_status', 0)
                    ->orderBy('created_at', 'desc')
                    ->first();


        $patient = $bill->patient;
        $service = $bill->service;
        $current_user = $user->name;
        $todayDateTime = date('d/m/Y H:i'); // Format: DD/MM/YYYY HH:MM:SS
        
         $pdfOptions = new Options();
         $pdfOptions->set('isRemoteEnabled', true);
 
         $pdf = new Dompdf($pdfOptions);
 
         $view = view('pdf.cashier_single_receipt_pdf', compact('patient', 'service', 'bill_id', 'current_user', 'todayDateTime'));
         $html = $view->render();

         $pdf->loadHtml($html);
 
         // Set paper size and orientation
         $pdf->setPaper('A4', 'portrait');
 
         // Render PDF (first page)
         $pdf->render();
 
         // Generate a unique file name for the PDF
         $fileName = 'receipt' . Carbon::now()->format('Ymd_His') . '.pdf';
 
         // Store the PDF file in the 'public' disk (you can choose a different disk if needed)
         Storage::disk('public')->put($fileName, $pdf->output());
 
         // Redirect the user to the download link
         $downloadLink = asset('storage/' . $fileName);
         return redirect($downloadLink);
        
    } 

    public function print_full_receipt(Request $request, Authenticatable $user){
        
        $patient_id = $request->patient_id;
        $currentDate = date('Y-m-d'); // Format: YYYY-MM-DD
    
        $bills = Bill::with(['service'])
            ->where('patient_id', $patient_id)
            ->where('pay_status', true)
            ->where('delete_status', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    
        if ($bills->isEmpty()) {
            dd("Aucune facture payée n'est disponible pour ce patient aujourd'hui");
        } else {
            $patient = $bills->first()->patient;
            $services = $bills->pluck('service'); // Extract services from bills
            $current_user = $user->name;
            $todayDateTime = date('d/m/Y H:i');
            $total = 0; // Initialize total as zero
    
            $paymentMethod = $patient->payment_method;
    
            if ($paymentMethod == 'Liquide') {
                $total = $services->sum('price');
            } else {
                $total = $services->sum('insurance');
            }
        }
    
        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);
    
        $pdf = new Dompdf($pdfOptions);
    
        $view = view('pdf.cashier_full_receipt_pdf', compact('patient', 'services', 'current_user', 'todayDateTime', 'total'));
        $html = $view->render();
    
        $pdf->loadHtml($html);
    
        $pdf->setPaper('A4', 'portrait');
    
        $pdf->render();
    
        $fileName = 'receipt' . Carbon::now()->format('Ymd_His') . '.pdf';
    
        Storage::disk('public')->put($fileName, $pdf->output());
    
        $downloadLink = asset('storage/' . $fileName);
        return redirect($downloadLink);
    }

    public function print_full_receipt_today(Request $request, Authenticatable $user){
        
        $patient_id = $request->patient_id;
        $currentDate = date('Y-m-d'); // Format: YYYY-MM-DD
        $today = Carbon::today();
    
        $bills = Bill::with(['service'])
            ->where('patient_id', $patient_id)
            ->where('pay_status', true)
            ->where('delete_status', 0)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();
    
        if ($bills->isEmpty()) {
            dd("Aucune facture payée n'est disponible pour ce patient aujourd'hui");
        } else {
            $patient = $bills->first()->patient;
            $services = $bills->pluck('service'); // Extract services from bills
            $current_user = $user->name;
            $todayDateTime = date('d/m/Y H:i');
            $total = 0; // Initialize total as zero
    
            $paymentMethod = $patient->payment_method;
    
            if ($paymentMethod == 'Liquide') {
                $total = $services->sum('price');
            } else {
                $total = $services->sum('insurance');
            }
        }
    
        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);
    
        $pdf = new Dompdf($pdfOptions);
    
        $view = view('pdf.cashier_full_receipt_pdf', compact('patient', 'services', 'current_user', 'todayDateTime', 'total'));
        $html = $view->render();
    
        $pdf->loadHtml($html);
    
        $pdf->setPaper('A4', 'portrait');
    
        $pdf->render();
    
        $fileName = 'receipt' . Carbon::now()->format('Ymd_His') . '.pdf';
    
        Storage::disk('public')->put($fileName, $pdf->output());
    
        $downloadLink = asset('storage/' . $fileName);
        return redirect($downloadLink);
    }

    public function bills_unpaid(Request $request){

        $bills = DB::table('bills')
            ->join('patients', 'bills.patient_id', '=', 'patients.id')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select('patients.patient_no', 'patients.fname', 'patients.lname', 'patients.payment_method', 'services.name', 'bills.quantity', 'patients.id', 'bills.created_at', 'bills.id as bill_id', 
            'bills.pay_status', 'bills.price as billsp')
            ->where('bills.pay_status', '=', 0)
            ->where('bills.delete_status', '=', 0)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $data = [
            'cuser'=> $request->user(), 
            'bills'=> $bills,
        ];
        return view('bill.bills_unpaid', $data);
    }
    
}
