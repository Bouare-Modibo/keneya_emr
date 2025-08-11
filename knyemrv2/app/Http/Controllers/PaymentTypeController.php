<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentType;

class PaymentTypeController extends Controller{
    
    public function index(Request $request){

        $pp = PaymentType::paginate(10);

        $data = [
          'cuser'=> $request->user(),
          'pp'=> $pp,
        ];
        return view('payment.index', $data);
    }
}
