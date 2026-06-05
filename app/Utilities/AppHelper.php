<?php

namespace App\Utilities;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;


class AppHelper
{

    // permission create helper
    public static function permissionGenrator($prefix)
    {
        $permission_postfix = ['_access', '_create', '_edit', '_delete', '_restore'];
        foreach ($permission_postfix as $postfix) {
            $name = $prefix . $postfix;
            Permission::create(['name' => $name]);
        }
    }

    // permission create helper
    public static function permissionCreate($name)
    {
        Permission::create(['name' => $name]);
    }

    // role create helper
    public static function roleGenrator($rolename)
    {
        Role::create(['name' => $rolename]);
    }

    // get time to time ago
    public static function get_time_ago($time)
    {
        $time_difference = time() - $time;

        if ($time_difference < 1) {
            return 'less than 1 second ago';
        }
        $condition = array(
            12 * 30 * 24 * 60 * 60 =>  'year',
            30 * 24 * 60 * 60       =>  'month',
            24 * 60 * 60            =>  'day',
            60 * 60                 =>  'hour',
            60                      =>  'minute',
            1                       =>  'second'
        );

        foreach ($condition as $secs => $str) {
            $d = $time_difference / $secs;

            if ($d >= 1) {
                $t = round($d);
                return 'about ' . $t . ' ' . $str . ($t > 1 ? 's' : '') . ' ago';
            }
        }
    }

    // cheak permission helper
    public static function checkPermission($permission)
    {
        abort_if(Gate::denies($permission), Response::HTTP_FORBIDDEN, '403 forbidden');
    }

}
