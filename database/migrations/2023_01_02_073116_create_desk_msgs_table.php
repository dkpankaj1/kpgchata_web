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
        Schema::create('desk_msgs', function (Blueprint $table) {
            $table->id();
            $table->string('desk');
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('designation');
            $table->text('bio');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('experience')->nullable();
            $table->string('since')->nullable();
            $table->text('body');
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
        Schema::dropIfExists('desk_msgs');
    }
};
