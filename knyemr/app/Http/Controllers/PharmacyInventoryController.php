<?php

namespace App\Http\Controllers;
use App\Models\PharmacyInventory;
use Illuminate\Support\Facades\DB;
use App\Models\DosageForm;
use Carbon\Carbon;

use Illuminate\Http\Request;

class PharmacyInventoryController extends Controller{
    
    public function index(Request $request){

        $items = DB::table('pharmacy_inventories')
                    ->join('dosage_forms', 'dosage_forms.id', '=', 'pharmacy_inventories.dosage_form_id')
                    ->select('pharmacy_inventories.*', 'dosage_forms.name as cat_name')
                    ->latest()
                    ->paginate(20);
        //dd($items);
        $data = [
            'cuser'=> $request->user(),
            'items'=> $items,
        ];
        return view('pharmacy_inventory.index', $data);
    }

    public function get_pharma_icat(Request $request){
        
        $data = [
          'cuser'=> $request->user(),
          'cat_list' => DosageForm::all(),
        ];
        return response()->json($data);
    }

    public function get_pharma_icatedit(Request $request){
        $item = PharmacyInventory::find($request->rid);
        $data = [
          'cat_list' => DosageForm::all(),
          'item' => $item,
        ];
        return response()->json($data);
    }

    public function create(Request $request){
        
        try {
            PharmacyInventory::create([
                'user_id' => $request->user()->id,
                'item_name' => $request->item_name,
                'price' => $request->price,
                'selling_price' => $request->selling_price,
                'quantity' => $request->quantity,
                'manufacture_name' => $request->manufacture_name,
                'item_location' => $request->item_location,
                'minimum_stock' => $request->minimum_stock,
                'category' => $request->category,
                'dosage_form_id' => $request->dosage_form_id,
                'expiry_date' => $request->expiry_date,
            ]);
        
            return back()->with("message", "Le produit a été ajouté avec succès");

        } catch (\Exception $e) {
            return back()->with("error", "Une erreur est survenue. Veuillez réessayer plus tard.");
        }
    }

    public function edit(Request $request){
        
        try {
            PharmacyInventory::where('id', $request->item_id)->update([
                'user_id' => $request->user()->id,
                'item_name' => $request->item_name,
                'price' => $request->price,
                'selling_price' => $request->selling_price,
                'quantity' => $request->quantity,
                'manufacture_name' => $request->manufacture_name,
                'item_location' => $request->item_location,
                'minimum_stock' => $request->minimum_stock,
                'category' => $request->category,
                'dosage_form_id' => $request->dosage_form_id,
                'expiry_date' => $request->expiry_date,
            ]);
        
            return back()->with("message", "Le produit a été modifié avec succès");

        } catch (\Exception $e) {
            return back()->with("error", "Une erreur est survenue. Veuillez réessayer plus tard.");
        }
    }

    public function deleteitem(Request $request){  
        $r_id = $request->iid;
        $catserv = PharmacyInventory::find($r_id)->delete();
        
        if ($catserv) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function outofstock(Request $request){
        $items = DB::table('pharmacy_inventories')
                    ->join('dosage_forms', 'dosage_forms.id', '=', 'pharmacy_inventories.dosage_form_id')
                    ->select('pharmacy_inventories.*', 'dosage_forms.name as cat_name')
                    ->where('pharmacy_inventories.quantity', 0)
                    ->latest()
                    ->paginate(20);
        
        $data = [
            'cuser'=> $request->user(),
            'items'=> $items,
        ];
        return view('pharmacy_inventory.out_of_stock', $data);
    }

    public function expiring_drugs(Request $request){
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(5);
    
        $items = DB::table('pharmacy_inventories')
                    ->join('dosage_forms', 'dosage_forms.id', '=', 'pharmacy_inventories.dosage_form_id')
                    ->select('pharmacy_inventories.*', 'dosage_forms.name as cat_name')
                    ->whereBetween('pharmacy_inventories.expiry_date', [$startDate, $endDate])
                    ->latest()
                    ->paginate(20);
        
        $data = [
            'cuser'=> $request->user(),
            'items'=> $items,
        ];
        return view('pharmacy_inventory.expiring_drugs', $data);
    }

    public function expired_drugs(Request $request){
        
        $today = Carbon::today();

        $items = DB::table('pharmacy_inventories')
                    ->join('dosage_forms', 'dosage_forms.id', '=', 'pharmacy_inventories.dosage_form_id')
                    ->select('pharmacy_inventories.*', 'dosage_forms.name as cat_name')
                    ->where('pharmacy_inventories.expiry_date', '<=', $today)
                    ->latest()
                    ->paginate(20);
        //dd($items);
        
        $data = [
            'cuser'=> $request->user(),
            'items'=> $items,
        ];
        return view('pharmacy_inventory.expired_drugs', $data);
    }

    public function low_stock(Request $request){
        
        $lowitems = DB::table('pharmacy_inventories')
                    ->join('dosage_forms', 'dosage_forms.id', '=', 'pharmacy_inventories.dosage_form_id')
                    ->select('pharmacy_inventories.*', 'dosage_forms.name as cat_name')
                    ->whereRaw('pharmacy_inventories.quantity <= pharmacy_inventories.minimum_stock')
                    ->latest()
                    ->paginate(20);
        //dd($items);
        
        $data = [
            'cuser'=> $request->user(),
            'lowitems'=> $lowitems,
        ];
        return view('pharmacy_inventory.low_stock', $data);
    }

    public function restock(Request $request){
        
        try {
            PharmacyInventory::where('id', $request->item_id)->update([
                'quantity' => $request->quantity,
            ]);
        
            return back()->with("message", "Le réapprovisionnement a été validé avec succès");

        } catch (\Exception $e) {
            return back()->with("error", "Une erreur est survenue. Veuillez réessayer plus tard.");
        }
    }
}
