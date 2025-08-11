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
    public function up(){

        Schema::table('assigned_patients', function (Blueprint $table) {
            $table->renameColumn('to_nurseid', 'nurse_name');
            $table->renameColumn('to_doctorid', 'doc_name');
            $table->renameColumn('from_rec', 'nurse_id');
            $table->integer('doc_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
