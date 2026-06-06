<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::table('administrations')->insertOrIgnore([
            [
                'title' => 'chairman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down()
    {
        DB::table('administrations')->where('title', 'chairman')->delete();
    }
};
