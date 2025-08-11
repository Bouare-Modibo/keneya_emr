<?php

namespace App\Http\Controllers;
use App\Models\DosageForm;

use Illuminate\Http\Request;

class DosageFormController extends Controller{
    
    public function index(Request $request){

        $data = [
            'cuser'=> $request->user(),
            'categories'=> DosageForm::latest()->paginate(10),
        ];
        return view('dosageform.index', $data);
    }

    public function adddosage(Request $request){
  
        $request->validate(
          [
              'name' => 'required',
          ],
          [
              'name.required' => 'Le nom est obligatoire',
          ]
        );
  
        $cat = DosageForm::create([
                      'name' => $request->name,
                    ]);
  
        if ($cat) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function deletedosageform(Request $request){
      
        $cat = $request->cat_id;
        $catserv = DosageForm::find($cat)->delete();
        
        if ($catserv) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
  
    }

    public function updatedosageform(Request $request){
        
        $request->validate(
            [
                'name' => 'required',
            ],
            [
                'name.required' => 'Le nom est obligatoire',
            ]
        );

        $affected = DosageForm::where('id', $request->cat_id)->update([
                  'name' => $request->name,
                ]);
  
        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }
}
