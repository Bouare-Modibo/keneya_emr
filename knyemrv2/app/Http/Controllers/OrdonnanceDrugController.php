<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\Admission;
use App\Models\ClinicDocument;
use App\Models\DrugsRequest;
use App\Models\OrdonnanceDrug;
use Illuminate\Http\Request;
use App\Models\PharmacyInventory;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

class OrdonnanceDrugController extends Controller{
    
    public function validatedrugs(Request $request){

        $patient_id = $request->patient_id;
        $user_id = $request->user()->id;
        $inputs = $request->input('inputs');
    
        DB::beginTransaction();
    
        try {
            // Create ordonnance
            $ordo = OrdonnanceDrug::create([
                'user_id' => $user_id,
                'patient_id' => $patient_id,
                'name' => '',
                'total' => 0
            ]);
    
            $total = 0;
    
            foreach ($inputs as $input) {
                $single_drug = PharmacyInventory::findOrFail($input['drug']);
    
                // Check stock
                if ($single_drug->quantity < $input['quantity']) {
                    DB::rollBack();
                    return back()->with('error', "Stock insuffisant pour {$single_drug->item_name}");
                }
    
                // Create drug request
                DrugsRequest::create([
                    'patient_id' => $patient_id,
                    'user_id' => $user_id,
                    'drug_quantity' => $input['quantity'],
                    'dosage' => $input['dosage'],
                    'service_id' => $single_drug->id,  // product id = PharmacyInventory
                    'drug_name' => $single_drug->item_name,
                    'ordonnance_drug_id' => $ordo->id,
                    'total_price' => $single_drug->selling_price * $input['quantity']
                ]);
    
                // Update stock
                $single_drug->decrement('quantity', $input['quantity']);
    
                // Update total
                $total += $single_drug->selling_price * $input['quantity'];
            }
    
            // Update ordonnance with total
            $ordo->update([
                'total' => $total,
                'name' => 'Ordonnance-No' . $ordo->id,
            ]);
    
            DB::commit();
    
            return back()->with('message', 'Ordonnance créée avec succès.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }
    
}
