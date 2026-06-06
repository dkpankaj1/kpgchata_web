<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\AboutUs;
use App\Models\HomePageIntro;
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



        // homepage intro migration
        HomePageIntro::create(['page_name' => 'home', 'heading' => "heading demo", 'subheading' => "sub-heading demo", 'body' => "intro body demo.."]);
        AboutUs::create(['page_name' => 'about', 'heading' => "aboutus heading demo", 'subheading' => "sub-heading demo", 'body' => "aboutus intro body demo.."]);
    }
}
