<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationThirdPartyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_third_party', function (Blueprint $table) {
            $table->id();

            $table->foreignId('third_party_id')->nullable();
            $table->foreignId('quotation_id')->nullable();
            $table->integer('third_party_quantity')->nullable();
            $table->integer('third_party_unitprice')->nullable();
            $table->integer('third_party_amount')->nullable();
            $table->string('third_party_remarks')->nullable();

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
        Schema::dropIfExists('quotation_third_party');
    }
}
