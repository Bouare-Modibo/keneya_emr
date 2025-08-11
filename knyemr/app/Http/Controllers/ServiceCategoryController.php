<?php

namespace App\Http\Controllers;
use App\Models\Service_category;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller{
    
    public function index(Request $request){

        $data = [
            'cuser'=> $request->user(),
            'categories'=> Service_category::latest()->paginate(10),
        ];
        return view('service_category.index', $data);
    }

    public function addcatservice(Request $request){
  
        $request->validate(
          [
              'cat_name' => 'required',
          ],
          [
              'cat_name.required' => 'Le nom est obligatoire',
          ]
        );
  
        $cat = Service_category::create([
                      'cat_name' => $request->cat_name,
                    ]);
  
        if ($cat) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function updatecatservice(Request $request){
        
        $request->validate(
            [
                'cat_name' => 'required',
            ],
            [
                'cat_name.required' => 'Le nom est obligatoire',
            ]
        );

        $affected = Service_category::where('id', $request->cat_id)->update([
                  'cat_name' => $request->cat_name,
                ]);
  
        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }


      public function deleteservicecat(Request $request){
      
        $cat = $request->cat_id;
        $catserv = Service_category::find($cat)->delete();
        
        if ($catserv) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
  
      }
}
