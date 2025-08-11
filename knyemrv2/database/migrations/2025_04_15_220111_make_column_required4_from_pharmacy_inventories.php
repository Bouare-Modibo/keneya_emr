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
            $table->integer('user_id')->nullable(false)->change();
            $table->string('item_name')->nullable(false)->change();
            $table->decimal('price', 10, 2)->nullable(false)->change();
            $table->decimal('selling_price', 10, 2)->nullable(false)->change();
            $table->integer('quantity')->nullable(false)->change();
            $table->integer('minimum_stock')->nullable(false)->change();
            $table->string('category')->nullable(false)->change();
            $table->date('expiry_date')->nullable(false)->change();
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
