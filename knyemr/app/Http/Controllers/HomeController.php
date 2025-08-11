<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use Carbon\Carbon;


class HomeController extends Controller{
    
    public function __construct(){
        $this->middleware(['auth']);
    }
	
    public function index(Request $request){

        $totalPatients = Patient::count();
        $today = Carbon::today();
        $today_p = Patient::whereDate('created_at', $today)->count();
        $totaapt = Appointment::count();

        $dischargedp = DB::table('admissions')
                        ->where('status', 'discharged')
                        ->count();
        $admittedp = DB::table('admissions')
                        ->where('status', 'admitted')
                        ->count();
        $data = [
          'cuser'=> $request->user(),
          'totalp'=> $totalPatients,
          'totalapt'=> $totaapt,
          'dischargedp'=> $dischargedp,
          'admittedp'=> $admittedp,
          'today_p'=> $today_p,
        //   'isNotAlive'=> Patient::where('lifestatus', false)->count(),
        ];
        return view('index', $data);
    }
}