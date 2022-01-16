<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id(); // job card no

            $table->string('job_card_no')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('vehicle_id');

            //$table->unsignedBigInteger('job_nature_id')->nullable();
            $table->text('job_nature_id')->nullable();
           // $table->longText('description')->nullable();

            $table->string('customer_signature')->nullable();
            $table->string('technical_signature')->nullable();
            $table->string('service_advisor_signature')->nullable();
            $table->string('approved_signature')->nullable();

            $table->timestamp('intime')->nullable();
            $table->text('note_id')->nullable();
            $table->bigInteger('odo')->nullable();
            $table->unsignedBigInteger('referrer_id')->nullable();
            // $table->dateTime('outtime');
            $table->timestamps(); // job date
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jobs');
    }
}
