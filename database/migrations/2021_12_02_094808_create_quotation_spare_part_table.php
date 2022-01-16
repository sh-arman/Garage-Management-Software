<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationSparePartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_spare_part', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('spare_part_id')->nullable();
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->integer('spare_part_quantity')->nullable();
            $table->integer('spare_part_unitprice')->nullable();
            $table->integer('spare_part_amount')->nullable();
            $table->string('spare_part_remarks')->nullable();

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
        Schema::dropIfExists('quotation_spare_part');
    }
}
