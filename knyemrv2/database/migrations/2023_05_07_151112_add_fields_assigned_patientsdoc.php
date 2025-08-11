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
        Schema::table('assigned_patient_doctors', function (Blueprint $table) {
            $table->integer('doc_id');
            $table->boolean('seen_status')->nullable();
            $table->string('nurse_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assigned_patient_doctors', function (Blueprint $table) {
            //
        });
    }
};
