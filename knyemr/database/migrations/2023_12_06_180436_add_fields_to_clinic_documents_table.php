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
        Schema::table('clinic_documents', function (Blueprint $table) {
            $table->text('hypothese_diagnostic')->nullable();
            $table->text('diagnostic_retenu')->nullable();
            $table->text('suivi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('clinic_documents', function (Blueprint $table) {
            //
        });
    }
};
