<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Options extends Controller{
    
    protected $options = [];

    public function set($key, $value){
        $this->options[$key] = $value;
    }

    public function getOptions(){
        return $this->options;
    }
}

