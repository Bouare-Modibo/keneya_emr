<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillTempController extends Controller{
    //
    public function __construct(){
        $this->middleware(['auth']);
    }
}
