<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller{
    
    public function index(Request $request){

        $userss = DB::table('users')
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->select('users.*', 'roles.name as fonction')
                ->latest()
                ->paginate(10);

        $data = [
          'cuser'=> $request->user(),
          'users'=> $userss,
        ];

        return view('user.index', $data);
    }

    public function create(Request $request){


        $passcode = Hash::make($request->password);
        User::create([
          'role_id' => $request->user_role,
          'user_name' => $request->username,
          'name' => $request->name,
          'speciality' => $request->speciality,
          'email' => $request->email,
          'password' => $passcode,
        ]);
  
        return back()->with("message", "L' utilisateur/utilisatrice a été créé avec succès");
    }

    public function role_user(Request $request){
  
        $affected = DB::table('roles')
                ->where('id', $request->role_id)
                ->update([
                  'name' => $request->name,
                ]);
  
        return back()->with("message", "Le role a été modifié avec succès");
    
    }

    public function deleteauser(Request $request){
      
        $user_id = $request->user_id;
        $user = User::find($user_id)->delete();
        
        if ($user) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function getuserrole(Request $request){
        $data = [
          'cuser'=> $request->user(),
          'user_role' => Role::all(),
        ];
        return response()->json($data);
    }

    public function user_edit(Request $request){
        $id = $request->id;
  
        $data = [
          'cuser'=> $request->user(),
          'user_role_data' => Role::all(),
          'user' => User::find($id),
        ];
  
        return response()->json($data);
    }

    public function user_update(Request $request){
  
        $affected = DB::table('users')
                ->where('id', $request->user_id)
                ->update([
                  'name' => $request->name,
                  'user_name' =>  $request->username,
                  'email' => $request->email,
                  'role_id' => $request->user_role_edit,
                ]);
  
        return back()->with("message", "L'utilisateur a été modifié avec succès");
    }

    public function my_profile(Request $request){

      $current_user = $request->user();

      $user = DB::table('users')
          ->join('roles', 'users.role_id', '=', 'roles.id')
          ->select('users.*', 'roles.name as fonction')
          ->where('users.id', '=', $current_user->id) 
          ->first();
          //dd($user);
      $data = [
        'cuser'=> $request->user(),
        'c_user'=> $user,
      ];

      return view('user.myprofile', $data);
    }

    public function userprofile_update(Request $request){
  
      $affected = DB::table('users')
              ->where('id', $request->user_id)
              ->update([
                'name' => $request->name,
                'user_name' =>  $request->username,
                'email' => $request->email,
              ]);

      return back()->with("message", "Votre profile a été modifié avec succès");
    }

    public function change_passcode(Request $request){

      $old_p = $request->oldpassword;
      $new_p = $request->newpassword;
      $user_id = $request->user_id;

      $user_himself = User::find($user_id)->get();
      $current_p = $user_himself->password;

      
  
      $affected = DB::table('users')
              ->where('id', $request->user_id)
              ->update([
                'name' => $request->name,
                'user_name' =>  $request->username,
                'email' => $request->email,
              ]);

      return back()->with("message", "Votre profile a été modifié avec succès");
    }


    public function doctor_list(Request $request){

        $docs = DB::table('users')
        ->join('roles', 'users.role_id', '=', 'roles.id')
        ->select('users.*', 'roles.name as fonction')
        ->where('users.role_id', '=', 2) 
        ->latest()
        ->paginate(10);

        $data = [
        'cuser'=> $request->user(),
        'docs'=> $docs,
        ];

        return view('reports.doctor_list', $data);
    }
}
