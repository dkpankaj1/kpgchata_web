<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Utilities\AppHelper;
use App\Utilities\ImageHandler;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        AppHelper::checkPermission('setting_edit');
        $setting = Setting::first();
        return view('admin.setting.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        AppHelper::checkPermission('setting_edit');

        $input = $request->validate([
            'name'              => 'required|string|max:255',
            'logo'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'favicon'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email'             => 'nullable|email|max:255',
            'phone'             => 'nullable|string|max:255',
            'address'           => 'nullable|string|max:500',
            'office_hour'       => 'nullable|string|max:255',
            'working_hours'     => 'nullable|string|max:255',
            'our_location'      => 'nullable|string|max:500',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'meta_keyword'      => 'nullable|string|max:500',
        ]);

        try {
            $setting = Setting::first() ?? new Setting();
            $imageHandler = new ImageHandler('setting');

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $uploaded = $imageHandler->upload($request->file('logo'));
                if ($uploaded) {
                    // Delete old logo if exists
                    if ($setting->logo) {
                        $imageHandler->delete($setting->logo);
                    }
                    $input['logo'] = $uploaded;
                }
            }

            // Handle favicon upload
            if ($request->hasFile('favicon')) {
                $uploaded = $imageHandler->upload($request->file('favicon'));
                if ($uploaded) {
                    // Delete old favicon if exists
                    if ($setting->favicon) {
                        $imageHandler->delete($setting->favicon);
                    }
                    $input['favicon'] = $uploaded;
                }
            }

            $setting->fill($input)->save();

            return redirect()->back()->with('success', 'Settings updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
