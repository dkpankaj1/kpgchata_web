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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('site_title');
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('office_hour')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('our_location')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            'site_name' => 'Kishan PG College',
            'site_title' => 'Kishan PG College',
            'email' => 'kpgchata@gmail.com',
            'phone' => '+91 9919823355',
            'address' => 'Hata,Paikauli, kushinagar U.P. 274149',
            'office_hour' => '09:00 AM - 05:00 PM',
            'working_hours' => '09:00 AM - 05:00 PM',
            'our_location' => 'https://maps.app.goo.gl/dhPSZ6HGBKn49NTs9',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
