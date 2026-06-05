<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GeneralSetting;

class GeneralSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        GeneralSetting::create(['name' => 'Main Logo','slug' => 'main-logo' ,'body' => 'Main Logo']);
        GeneralSetting::create(['name' => 'Site Name','slug' => 'site-name' ,'body' => 'Site Name']);
        GeneralSetting::create(['name' => 'Site Title','slug' => 'site-title' ,'body' => 'Site Title']);
        GeneralSetting::create(['name' => 'Office Hour','slug' => 'office-hour' ,'body' => 'Office Hour: 08:00am - 6:00pm']);
        GeneralSetting::create(['name' => 'Working Hours','slug' => 'working-hours' ,'body' => 'Mon-Sat:10:00 AM To 6:00 PM']);
        GeneralSetting::create(['name' => 'Out Location','slug' => 'our-location' ,'body' => '24 Tech Roqad st Ny 10023']);
        GeneralSetting::create(['name' => '24 us support','slug' => '24-us-support' ,'body' => 'info@example.com']);
        GeneralSetting::create(['name' => 'About Our Academy','slug' => 'about-our-academy' ,'body' => 'sdhjkf gskjdhf gkjs hdgfj hsdgfj khgsdkjf hgsdjk hfgjk hsdgf jhsd']);
        GeneralSetting::create(['name' => 'Office Address','slug' => 'office-address' ,'body' => 'hgsd kfj hgs dfjhg ds']);
        GeneralSetting::create(['name' => 'Our Phone Number','slug' => 'our-phone-number' ,'body' => '+12-323-778-4054']);
        GeneralSetting::create(['name' => 'Our Email','slug' => 'our-email' ,'body' => 'info@example.com']);
        GeneralSetting::create(['name' => 'Academy Calender','slug' => 'academy-calender' ,'body' => 'upload']);
        GeneralSetting::create(['name' => 'Academy Tour','slug' => 'academy-tour' ,'body' => 'http://youtube.com']);
        GeneralSetting::create(['name' => 'Admission Process','slug' => 'admission-process' ,'body' => 'http://youtube.com']);
        GeneralSetting::create(['name' => 'Fee Structure','slug' => 'fee-structure' ,'body' => 'http://youtube.com']);
        GeneralSetting::create(['name' => 'Student Instruction','slug' => 'student-instruction' ,'body' => 'http://youtube.com']);
    }
}
