<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_type'); // 0 = thirdparty 1. sparepart
            $table->string('company_name')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_website')->nullable();
            $table->longText('company_address')->nullable();
            $table->string('company_postal_code')->nullable();
            $table->string('supplier_name');
            $table->string('supplier_phone');
            $table->string('supplier_email')->nullable();
            $table->text('supplier_nid')->nullable();
            $table->text('supplier_trade_licence')->nullable();
            $table->text('supplier_etin')->nullable();
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('vendors');
    }
}
