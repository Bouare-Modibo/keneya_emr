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
        Schema::table('pharmacy_inventories', function (Blueprint $table) {
            $table->string('user_id')->nullable(false)->change();
            $table->string('item_name')->nullable(false)->change();
            $table->string('price')->nullable(false)->change();
            $table->string('selling_price')->nullable(false)->change();
            $table->string('quantity')->nullable(false)->change();
            $table->string('minimum_stock')->nullable(false)->change();
            $table->string('category')->nullable(false)->change();
            $table->string('expiry_date')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pharmacy_inventories', function (Blueprint $table) {
            //
        });
    }
};
