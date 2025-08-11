<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model{

    use HasFactory;
    protected $guarded = [];

    public function paymentTypes(){
        return $this->belongsToMany(PaymentType::class, 'payment_services')
                    ->withPivot('price')
                    ->withTimestamps();
    }
}
