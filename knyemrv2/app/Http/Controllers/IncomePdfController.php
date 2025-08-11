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
use App\Models\DrugsRequest;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

class IncomePdfController extends Controller{

    private function generatePDF($data, $fileName){

        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);
    
        $pdf = new Dompdf($pdfOptions);
        $view = view('incomespdf.' . $fileName, $data);
    
        $pdf->loadHtml($view->render());
        // $pdf->setPaper('A4', 'portrait');
        $pdf->setPaper([0, 0, 380, 320], 'portrait');
        $pdf->render();
    
        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function our_incomes_pdf(Request $request){

        $date1 = $request->date1;
        $date2 = $request->date2;
    
        // Validate that both dates are present
        if (empty($date1) || empty($date2)) {
            return back()->with('error', 'Les deux dates (Du et Au) sont requises.');
        }
    
        $date1 = Carbon::parse($date1)->startOfDay();
        $date2 = Carbon::parse($date2)->endOfDay();
    
        $query = DB::table('bills')
            ->join('services', 'bills.service_id', '=', 'services.id')
            ->join('patients', 'bills.patient_id', '=', 'patients.id')
            ->select(
                'services.name',
                'bills.quantity',
                'bills.price',
                'bills.created_at',
                'bills.id as bill_id',
                'bills.payment_method',
                'bills.pay_status',
                'patients.fname',
                'patients.lname',
                'patients.patient_no'
            )
            ->where('bills.delete_status', 0)
            ->where('bills.pay_status', 1)
            ->whereBetween('bills.created_at', [$date1, $date2]);
    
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
    
        $fileName = "all_incomes_pdf";
    
        return $this->generatePDF($data, $fileName);
    }
    
}
