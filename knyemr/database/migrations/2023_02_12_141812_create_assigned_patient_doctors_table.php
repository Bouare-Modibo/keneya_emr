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
        Schema::create('assigned_patient_doctors', function (Blueprint $table) {
            $table->id();
            $table->integer('service_id');
            $table->integer('patient_id');
            $table->integer('user_id');
            $table->boolean('to_doctor');
            $table->integer('vitals_record_id');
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
        Schema::dropIfExists('assigned_patient_doctors');
    }
};
