<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model{
    
    use HasFactory;
    protected $guarded = [];
    // protected $fillable = [
    //     'fname',
    //     'lname' ,
    //     'number' ,
    //     'payment_method',
    //     'email' ,
    //     'address',
    //     'urgent_name',
    //     'urgent_number'
    //   ];

    public function vital_signs(){
        return $this->hasMany(VitalSign::class);
    }
}
