<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pharmacy_inventories', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->string('item_name')->nullable();
            $table->float('price')->nullable();
            $table->float('selling_price')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('manufacture_name')->nullable();          
            $table->integer('minimum_stock')->nullable();
            $table->string('item_location')->nullable();
            $table->string('category')->nullable();
            $table->string('dosage_form')->nullable();
            $table->boolean('prescription_required')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('date_added')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pharmacy_inventories');
    }
};
