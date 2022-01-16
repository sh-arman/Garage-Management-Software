<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationServiceChargeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_service_charge', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('service_category_id')->nullable();
            $table->unsignedBigInteger('service_charge_id')->nullable();
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->string('service_charge_amount')->nullable();
            $table->string('service_charge_remarks')->nullable();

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
        Schema::dropIfExists('quotation_service_charge');
    }
}
