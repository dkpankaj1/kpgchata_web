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
        Schema::create('razor_pay_payments', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->string('amount');
            $table->string('status');
            $table->unsignedBigInteger('student_registration_id');
            $table->foreign('student_registration_id')->references('id')->on('student_registrations');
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
        Schema::dropIfExists('razor_pay_payments');
    }
};
