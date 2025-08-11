<?php

namespace App\Http\Controllers;
use App\Models\Service_category;
use App\Models\Service;
use App\Models\PaymentType;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ServiceController extends Controller{
    
    public function index(Request $request){

        $ss = DB::table('services')
                ->join('service_categories', 'services.service_cat_id', '=', 'service_categories.id')
                ->select('services.*', 'service_categories.cat_name')
                ->latest()
                ->paginate(10);

        $data = [
          'cuser'=> $request->user(),
          'services'=> $ss,
        ];
        return view('services.index', $data);
    }

    public function index_price(){
        
        $services = Service::with('paymentTypes')->paginate(10);

        return view('services.index_price', compact('services'));
    }

    public function adding_service_price(Request $request){
        
      $ss = DB::table('services')
        ->join('service_categories', 'services.service_cat_id', '=', 'service_categories.id')
        ->select('services.*', 'service_categories.cat_name')
        ->latest()
        ->get();

      $pp = PaymentType::all();

      $data = [
        'cuser'=> $request->user(),
        'ss' => $ss,
        'pp' => $pp,
      ];

      return view('services.service_price_form', $data);
  }

  public function add_aservice_price(Request $request)
  {
      try {
          $service = Service::findOrFail($request->service_id);
          $paymentType = PaymentType::findOrFail($request->payment_type_id);
  
          // Check if the pivot already exists
          $exists = $service->paymentTypes()
              ->where('payment_type_id', $paymentType->id)
              ->exists();
  
          if ($exists) {
              // Update existing pivot
              $service->paymentTypes()->updateExistingPivot($paymentType->id, [
                  'price' => $request->price
              ]);
  
              return back()->with("message", "Prix mis à jour avec succès.");
          } else {
              // Attach new if not exists
              $service->paymentTypes()->attach($paymentType->id, [
                  'price' => $request->price
              ]);
  
              return back()->with("message", "Prix ajouté avec succès.");
          }
  
      } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
          return back()->with("error", "Service ou méthode de paiement introuvable.");
      } catch (\Exception $e) {
          return back()->with("error", "Une erreur est survenue : " . $e->getMessage());
      }
  }
  
  

    public function deleteaservice(Request $request){
      
        $service_id = $request->ser_id;
        $service = Service::find($service_id)->delete();
        
        if ($service) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function addaserviceform(Request $request){
        $data = [
          'cuser'=> $request->user(),
          'cat_ser' => Service_category::all(),
        ];
        return response()->json($data);
    }

    public function addaservice(Request $request){

        Service::create([
          'name' => $request->fname,
          'service_cat_id' =>  $request->service_category_add_ser,
        ]);
  
        return back()->with("message", "Le srvice a été créé avec succès");
    }

    public function service_edit(Request $request){
      $id = $request->id;

      $data = [
        'cuser'=> $request->user(),
        'cat_ser' => Service_category::all(),
        'service' => Service::find($id),
      ];

      return response()->json($data);
    }

    public function service_update(Request $request){

      $affected = DB::table('services')
              ->where('id', $request->service_id)
              ->update([
                'name' => $request->fname,
                'service_cat_id' => $request->service_category_edit_ser,
              ]);

      return back()->with("message", "Le service a été modifié avec succès");
    }

}