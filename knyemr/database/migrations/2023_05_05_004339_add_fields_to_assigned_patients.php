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
        Schema::table('assigned_patients', function (Blueprint $table) {
            $table->integer('from_rec');
            $table->boolean('status');
            $table->boolean('seen_status');
            $table->integer('user_id')->unsigned()->nullable()->change();
            $table->boolean('to_nurse')->unsigned()->nullable()->change();
            $table->boolean('to_doctor')->unsigned()->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assigned_patients', function (Blueprint $table) {
            //
        });
    }
};
