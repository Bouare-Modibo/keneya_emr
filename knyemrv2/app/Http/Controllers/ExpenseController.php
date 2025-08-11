<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Expense;
use Carbon\Carbon;
use App\Models\User;
use Dompdf\Dompdf;

class ExpenseController extends Controller{
    
    public function index(Request $request){

        $search_value = $request->search_value;
    
        $query = DB::table('expenses')
            ->join('users', 'expenses.user_id', '=', 'users.id')
            ->select('expenses.*', 'users.name as respon')
            ->where('expenses.delete_status', 0);
    
        if (!empty($search_value)) {
            $query->where('expenses.id', '=', $search_value);
        }
    
        $exps = $query->orderBy('expenses.created_at', 'desc')->paginate(10);
    
        $data = [
            'cuser' => $request->user(),
            'exps' => $exps,
            'search_value' => $search_value,
        ];
    
        return view('expenses.index', $data);
    }

    public function add_expense(Request $request){
        try {
            Expense::create([
                'user_id'     => $request->user()->id,
                'amount'      => $request->amount,
                'category'    => $request->category,
                'description' => $request->desc,
            ]);
    
            return back()->with("message", "Le service a été créé avec succès");
    
        } catch (\Exception $e) {
            return back()->with("error", "Erreur lors de la création de la dépense : " . $e->getMessage());
        }
    }

    public function edit_expense(Request $request){

        $id = $request->exid;
    
        $expense = Expense::find($id);
    
        if (!$expense) {
            return back()->with("error", "Dépense introuvable.");
        }
    
        // Vérifie que la dépense appartient à l'utilisateur actuel
        if ($expense->user_id !== $request->user()->id) {
            return back()->with("error", "Vous n'êtes pas autorisé à modifier cette dépense.");
        }
    
        try {
            $expense->update([
                'amount'      => $request->amount,
                'category'    => $request->category,
                'description' => $request->desc,
            ]);
    
            return back()->with("message", "La dépense a été modifiée avec succès");
    
        } catch (\Exception $e) {
            return back()->with("error", "Erreur lors de la modification de la dépense : " . $e->getMessage());
        }
    }    
    
    public function delete_expense(Request $request)
    {
        $ex_id = $request->ex_id;
        $user = $request->user();
    
        // Vérifie si l'utilisateur est un administrateur
        if ($user->role_id !== 1) {
            return response()->json(['status' => 'unauthorized']);
        }
    
        $expense = Expense::find($ex_id);
    
        if ($expense) {
            $expense->delete_status = true;
            $expense->save();
    
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function expense_report(Request $request){

        $date1 = $request->date1;
        $date2 = $request->date2;
    
        // Définir la plage de dates
        if (!empty($date1) && !empty($date2)) {
            $start = Carbon::parse($date1)->startOfDay();
            $end = Carbon::parse($date2)->endOfDay();
        } else {
            $start = Carbon::today()->startOfDay();
            $end = Carbon::today()->endOfDay();
        }
    
        $exps = DB::table('expenses')
            ->join('users', 'expenses.user_id', '=', 'users.id')
            ->select('expenses.*', 'users.name as respon')
            ->where('expenses.delete_status', 0)
            ->whereBetween('expenses.created_at', [$start, $end])
            ->orderBy('expenses.created_at', 'desc')
            ->get();
    
        // Total montant et nombre de dépenses
        $totalAmount = $exps->sum('amount');
        $totalCount = $exps->count();
    
        $data = [
            'cuser' => $request->user(),
            'exps' => $exps,
            'date1' => $start,
            'date2' => $end,
            'totalAmount' => $totalAmount,
            'totalCount' => $totalCount,
        ];
    
        return view('expenses.expense_report', $data);
    }    
    
    public function expense_report_pdf(Request $request){
        
        $date1 = $request->date1;
        $date2 = $request->date2;
    
        // Définir la plage de dates
        if (!empty($date1) && !empty($date2)) {
            $start = Carbon::parse($date1)->startOfDay();
            $end = Carbon::parse($date2)->endOfDay();
        } else {
            $start = Carbon::today()->startOfDay();
            $end = Carbon::today()->endOfDay();
        }
    
        $exps = DB::table('expenses')
            ->join('users', 'expenses.user_id', '=', 'users.id')
            ->select('expenses.*', 'users.name as respon')
            ->where('expenses.delete_status', 0)
            ->whereBetween('expenses.created_at', [$start, $end])
            ->orderBy('expenses.created_at', 'desc')
            ->get();
    
        // Total montant et nombre de dépenses
        $totalAmount = $exps->sum('amount');
        $totalCount = $exps->count();
    
        $data = [
            'cuser' => $request->user(),
            'exps' => $exps,
            'date1' => $start,
            'date2' => $end,
            'totalAmount' => $totalAmount,
            'totalCount' => $totalCount,
        ];

        $fileName = "all_expenses_pdf";
    
        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);
    
        $pdf = new Dompdf($pdfOptions);
        $view = view('incomespdf.' . $fileName, $data);
    
        $pdf->loadHtml($view->render());
        // $pdf->setPaper('A4', 'portrait');
        $pdf->setPaper([0, 0, 380, 300], 'portrait');
        $pdf->render();
    
        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }
    
}
