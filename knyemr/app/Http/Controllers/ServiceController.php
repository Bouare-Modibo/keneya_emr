<?php

namespace App\Http\Controllers;
use App\Models\Service_category;
use App\Models\Service;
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
          'price' => $request->price,
          'insurance' => $request->insurance,
          'corporate' => $request->corp,
        ]);
  
        return back()->with("message", "Le srvice a été créé avec succès");
        //return redirect()->route('patients_index')->with("message", "Patient created");
        //return view('pages.contactsl', $data);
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

      //$patient_himself = Patient::find($request->patient_id);

      $affected = DB::table('services')
              ->where('id', $request->service_id)
              ->update([
                'name' => $request->fname,
                'price' =>  $request->price,
                'insurance' => $request->insurance,
                'corporate' => $request->corp,
                'service_cat_id' => $request->service_category_edit_ser,
              ]);

      return back()->with("message", "Le service a été modifié avec succès");
    }


}
