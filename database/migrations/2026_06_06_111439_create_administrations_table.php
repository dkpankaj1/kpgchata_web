<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::create('administrations', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('name')->nullable();
            $table->string('designation')->nullable();
            $table->text('bio')->nullable();
            $table->text('message')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamps();
        });
        DB::table('administrations')->insert([
            [
                'title' => 'chairman',
            ],
            [
                'title' => 'director',
            ],
            [
                'title' => 'principal',
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('administrations');
    }
};
