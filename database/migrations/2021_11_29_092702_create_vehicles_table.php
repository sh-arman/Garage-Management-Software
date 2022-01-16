<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('model_id');
            $table->string('year')->nullable();
            $table->string('seats')->nullable();
            $table->string('colour')->nullable();
            $table->string('body_style')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('cc')->nullable();
            $table->string('country_origin')->nullable();
            $table->string('metro');
            $table->string('serial');
            $table->string('number_plate')->unique()->nullable();
            $table->string('registration_number');
            $table->string('chesis_number')->unique();
            $table->string('engine_number')->unique();
            // $table->bigInteger('odo')->nullable(); // Speed meter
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
        Schema::dropIfExists('vehicles');
    }
}
