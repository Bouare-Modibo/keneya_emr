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
            $table->dropColumn('dosage_form_id');
            $table->dropColumn('date_added');
            $table->dropColumn('dosage_form');
            $table->dropColumn('prescription_required');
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
