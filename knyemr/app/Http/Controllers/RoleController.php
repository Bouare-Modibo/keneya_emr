<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

class RoleController extends Controller{
    
    public function index(Request $request){

        $data = [
            'cuser'=> $request->user(),
            'roles'=> Role::latest()->paginate(10),
        ];

        return view('role.index', $data);
    }

    public function role_create(Request $request){
  
        Role::create([
          'name' => $request->name,
        ]);
  
        return back()->with("message", "Le role a été créé avec succès");
    }

    public function role_update(Request $request){
  
        $affected = DB::table('roles')
                ->where('id', $request->role_id)
                ->update([
                  'name' => $request->name,
                ]);
  
        return back()->with("message", "Le role a été modifié avec succès");
    
    }

    public function deleteuserrole(Request $request){
      
        $role_id = $request->role_id;
        $role = Role::find( $role_id)->delete();
        
        if ($role) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }
}
