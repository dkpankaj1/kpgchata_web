<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\AboutUs;
use App\Models\AcademySession;
use App\Models\Homepage;
use App\Models\HomePageIntro;
use App\Models\KeyValue;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call(PermissionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(UsersSeeder::class);
        $this->call(GeneralSettingSeeder::class);

        // Academy Session Migration
        $ac_session = ['2020', '2021', '2022', '2023', '2024', '2025'];
        foreach ($ac_session as $year)
            AcademySession::create(['academy_session' => $year]);


        // key value Migration
        KeyValue::create(['_key' => 'academy_rule', '_value' => 'null']);


        // homepage intro migration
        HomePageIntro::create(['page_name' => 'home', 'heading' => "heading demo", 'subheading' => "sub-heading demo", 'body' => "intro body demo.."]);
        AboutUs::create(['page_name' => 'about', 'heading' => "aboutus heading demo", 'subheading' => "sub-heading demo", 'body' => "aboutus intro body demo.."]);
    }
}
