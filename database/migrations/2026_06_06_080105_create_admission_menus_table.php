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
        Schema::create('admission_menus', function (Blueprint $table) {
            $table->id();
            $table->string('menu')->unique();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('document')->nullable();
            $table->timestamps();
        });

        DB::table('admission_menus')->insert(
            [
                [
                    'menu' => 'admission-process',
                    'title' => '',
                    'body'  => ''
                ],
                [
                    'menu' => 'student-instruction',
                    'title' => '',
                    'body'  => ''
                ]
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admission_menus');
    }
};
