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
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->integer('pulse')->nullable();
            $table->integer('temperature')->nullable();
            $table->integer('respiratory_rate')->nullable();
            $table->integer('saturation')->nullable();
            $table->integer('blood_pressure')->nullable();
            $table->integer('blood_sugar')->nullable();
            $table->integer('weight')->nullable();
            $table->integer('height')->nullable();
            $table->text('complain')->nullable();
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
        Schema::dropIfExists('vital_signs');
    }
};
