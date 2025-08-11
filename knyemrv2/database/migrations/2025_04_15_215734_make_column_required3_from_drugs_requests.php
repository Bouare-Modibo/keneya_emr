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
        Schema::table('drugs_requests', function (Blueprint $table) {
            $table->integer('user_id')->nullable(false)->change();
            $table->integer('patient_id')->nullable(false)->change();
            $table->integer('service_id')->nullable(false)->change();
            $table->integer('drug_quantity')->nullable(false)->change();
            $table->string('dosage')->nullable(false)->change();
            $table->string('drug_name')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('drugs_requests', function (Blueprint $table) {
            //
        });
    }
};
