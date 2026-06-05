<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Utilities\AppHelper;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // create permission for permission
        AppHelper::permissionGenrator('permission');

        // create permission for roles
        AppHelper::permissionGenrator('role');

        // create permission for user
        AppHelper::permissionGenrator('user');


        #################################################################

        // create permission for homepage intro
        AppHelper::permissionCreate('aboutus_access');
        AppHelper::permissionCreate('aboutus_edit');

        // create permission for best student
        AppHelper::permissionGenrator('best_student');

        // create permission for desk
        AppHelper::permissionGenrator('desk');


        // create permission for event
        AppHelper::permissionGenrator('event');

        // create permission for fects
        AppHelper::permissionGenrator('fect');


        // create permission for faculty
        AppHelper::permissionGenrator('faculty');

        // create permission for gallery
        AppHelper::permissionGenrator('gallery');
        AppHelper::permissionGenrator('gallery_images');

        // create permission for general setting
        AppHelper::permissionCreate('general_setting_access');
        AppHelper::permissionCreate('general_setting_edit');

        // create permission for homepage
        AppHelper::permissionCreate('homepage_access');
        AppHelper::permissionCreate('homepage_edit');


        // create permission for homepage intro
        AppHelper::permissionCreate('homepage_intro_access');
        AppHelper::permissionCreate('homapage_intro_edit');


        // create permission for image slider
        AppHelper::permissionGenrator('image_slider');


        // create permission for media
        AppHelper::permissionGenrator('media');

        // create permission for notice_board
        AppHelper::permissionGenrator('notice_board');


        // create permission for prospectus
        AppHelper::permissionGenrator('prospectus');

        // create permission for testminial
        AppHelper::permissionGenrator('testmonial');


        // create permission for seo setting
        AppHelper::permissionCreate('seo_setting_access');
        AppHelper::permissionCreate('seo_setting_edit');
    }
}
