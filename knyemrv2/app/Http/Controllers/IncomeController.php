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
use App\Models\DrugsRequest;
use App\Models\Assigned_patient;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

class IncomeController extends Controller{

    public function our_incomes(Request $request){

        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $query = DB::table('bills')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->join('patients', 'bills.patient_id', '=', 'patients.id')
            ->select('services.name',
                'bills.quantity', 'bills.price', 'bills.created_at','bills.id as bill_id','bills.payment_method', 'bills.pay_status',
                'patients.fname', 'patients.lname', 'patients.patient_no'
            )
            ->where('bills.delete_status', 0)
            ->where('bills.pay_status', 1);
    
        if (!empty($date1) && !empty($date2)) {
            $date1 = Carbon::parse($date1)->startOfDay();
            $date2 = Carbon::parse($date2)->endOfDay();
        } else {
            $date1 = Carbon::now()->startOfDay();
            $date2 = Carbon::now()->endOfDay();
        }
    
        $query->whereBetween('bills.created_at', [$date1, $date2]);
    
        $billss = $query->get();
    
        $totalPrice = $billss->where('payment_method', 'Cash')->sum('price');
        $totalInsurance = $billss->where('payment_method', '!=', 'Cash')->sum('price');
        $billCount = $billss->count();
    
        //  Drug Income
        $totalDrugIncome = DB::table('drugs_requests')
            ->whereBetween('created_at', [$date1, $date2])
            ->sum('total_price');
    
        //  Grand Total
        $grandTotal = $totalPrice + $totalInsurance + $totalDrugIncome;
    
        $data = [
            'cuser' => $request->user(),
            'billss' => $billss,
            'date1' => $date1,
            'date2' => $date2,
            'totalPrice' => $totalPrice,
            'totalInsurance' => $totalInsurance,
            'totalDrugIncome' => $totalDrugIncome,
            'billCount' => $billCount,
            'grandTotal' => $grandTotal,
        ];
    
        return view('incomes.all_incomes', $data);
    }

    public function patients_list_income(Request $request){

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
        
        return view('incomes.patients_list_income', $data);
    }

    public function patient_generated_income(Request $request){
        
        $date1 = $request->date1;
        $date2 = $request->date2;
        $patient_id = $request->id;
    
        $patient = Patient::find($patient_id);
    
        if (!$patient) {
            return back()->with("error", "Patient non trouvé");
        }
    
        // Set default date range or parse input
        if (!empty($date1) && !empty($date2)) {
            $start = Carbon::parse($date1)->startOfDay();
            $end = Carbon::parse($date2)->endOfDay();
        } else {
            $start = Carbon::now()->startOfDay();
            $end = Carbon::now()->endOfDay();
        }
    
        // Fetch bills within the date range
        $bills = DB::table('bills')
            ->join('patients', 'bills.patient_id', '=', 'patients.id')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->select(
                'patients.lname',
                'patients.fname',
                'patients.patient_no',
                'patients.payment_method',
                'services.name',
                'bills.quantity',
                'patients.id',
                'bills.created_at',
                'bills.id as bill_id',
                'bills.pay_status',
                'bills.price as billsp',
                'bills.payment_method'
            )
            ->where('bills.patient_id', '=', $patient_id)
            ->where('bills.delete_status', '=', 0)
            ->whereBetween('bills.created_at', [$start, $end])
            ->orderBy('bills.created_at', 'desc')
            ->get();

            $drugRecords = DB::table('drugs_requests')
                ->join('patients', 'patients.id', '=', 'drugs_requests.patient_id')
                ->select(
                    'drugs_requests.drug_name',
                    'drugs_requests.dosage',
                    'drugs_requests.drug_quantity',
                    'drugs_requests.total_price',
                    'drugs_requests.created_at',
                    'patients.fname',
                    'patients.lname',
                    'patients.patient_no',
                    'patients.payment_method'
                )
                ->where('drugs_requests.patient_id', $patient_id)
                ->whereBetween('drugs_requests.created_at', [$start, $end])
                ->orderBy('drugs_requests.created_at', 'desc')
                ->get();
    
        // Totals
        $totalDrugIncome = DB::table('drugs_requests')
        ->where('patient_id', $patient_id)
        ->whereBetween('created_at', [$start, $end])
        ->sum('total_price');

        // Totals
        $totalPrice = $bills->where('payment_method', 'Cash')->sum('billsp');
        $totalInsurance = $bills->where('payment_method', '!=', 'Cash')->sum('billsp');
        $billCount = $bills->count();
        $grandTotal = $totalPrice + $totalInsurance + $totalDrugIncome;

        $data = [
            'cuser' => $request->user(),
            'patient' => $patient,
            'bills' => $bills,
            'drugRecords' => $drugRecords,
            'date1' => $start,
            'date2' => $end,
            'totalPrice' => $totalPrice,
            'totalInsurance' => $totalInsurance,
            'totalDrugIncome' => $totalDrugIncome,
            'billCount' => $billCount,
            'grandTotal' => $grandTotal,
        ];
    
        return view('incomes.patient_generated_income', $data);
    }

    public function pharmacy_incomes(Request $request){

        $date1 = $request->date1;
        $date2 = $request->date2;

        // Set date range
        if (!empty($date1) && !empty($date2)) {
            $start = Carbon::parse($date1)->startOfDay();
            $end = Carbon::parse($date2)->endOfDay();
        } else {
            $start = Carbon::now()->startOfDay();
            $end = Carbon::now()->endOfDay();
        }

        // Get drug requests for the patient within the date range
        $drugRecords = DB::table('drugs_requests')
            ->join('patients', 'patients.id', '=', 'drugs_requests.patient_id')
            ->select(
                'drugs_requests.drug_name',
                'drugs_requests.dosage',
                'drugs_requests.drug_quantity',
                'drugs_requests.total_price',
                'drugs_requests.created_at',
                'patients.fname',
                'patients.lname',
                'patients.patient_no',
                'patients.payment_method'
            )
            ->whereBetween('drugs_requests.created_at', [$start, $end])
            ->orderBy('drugs_requests.created_at', 'desc')
            ->get();

        // Calculate total drug income
        $totalDrugIncome = DB::table('drugs_requests')
            ->whereBetween('created_at', [$start, $end])
            ->sum('total_price');

        $data = [
            'cuser' => $request->user(),
            'drugRecords' => $drugRecords,
            'date1' => $start,
            'date2' => $end,
            'totalDrugIncome' => $totalDrugIncome,
        ];

        return view('incomes.drugs_income', $data);
    }

    

}
