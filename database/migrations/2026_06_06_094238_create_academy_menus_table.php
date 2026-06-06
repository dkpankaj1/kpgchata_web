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
        Schema::create('academy_menus', function (Blueprint $table) {
            $table->id();
            $table->string('menu')->unique();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('document')->nullable();
            $table->timestamps();
        });

        DB::table('academy_menus')->insert(
            [
                [
                    'menu' => 'academy-calendar',
                    'title' => '',
                    'body'  => ''
                ],
                [
                    'menu' => 'faculty',
                    'title' => '',
                    'body'  => ''
                ],
                [
                    'menu' => 'academy-rule',
                    'title' => '',
                    'body'  => ''
                ],
                [
                    'menu' => 'facility',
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
        Schema::dropIfExists('academy_menus');
    }
};
