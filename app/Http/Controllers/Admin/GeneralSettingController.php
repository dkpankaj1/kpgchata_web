<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GeneralSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('general_setting_access');
        return view('admin.setting.general.index', ['settings' => GeneralSetting::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        AppHelper::checkPermission('general_setting_create');
        return view('admin.setting.general.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        AppHelper::checkPermission('general_setting_create');
        $input = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:general_settings,slug',
            'body' => 'required',
        ]);
        try {
            $setting = GeneralSetting::create($input);
            if ($request->hasFile('media')) {
                $setting->addMediaFromRequest('media')->toMediaCollection('generalsetting');
            }
            return redirect()->route('admin.general-setting.index')->with('success', env('CRUD_CREATE_SUCCESS_MSG'));
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\GeneralSetting  $general_setting
     * @return \Illuminate\Http\Response
     */
    public function show(GeneralSetting $general_setting)
    {
        AppHelper::checkPermission('general_setting_access');
        return view('admin.setting.general.show', ['setting' => $general_setting]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GeneralSetting  $general_setting
     * @return \Illuminate\Http\Response
     */
    public function edit(GeneralSetting $general_setting)
    {
        AppHelper::checkPermission('general_setting_edit');
        return view('admin.setting.general.edit', ['setting' => $general_setting]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GeneralSetting  $general_setting
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GeneralSetting $general_setting)
    {
        AppHelper::checkPermission('general_setting_edit');
        $request->merge(['slug' => Str::slug($request->name)]);
        $input = $request->validate([
            'name' => 'required',
            'body' => 'required',
        ]);
        $data = ['name' => $request->name,'slug' => $general_setting->slug,'body' => $request->body];
        try {
            $general_setting->update($data);
            if ($request->hasFile('media')) {
                $general_setting->clearMediaCollection();
                $general_setting->addMediaFromRequest('media')->toMediaCollection('generalsetting');
            }
            return redirect()->route('admin.general-setting.index')->with('success', env('CRUD_UPDATE_SUCCESS_MSG'));
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GeneralSetting  $general_setting
     * @return \Illuminate\Http\Response
     */
    public function destroy(GeneralSetting $general_setting)
    {
        AppHelper::checkPermission('general_setting_delete');
        if ($general_setting->delete())
            return redirect()->back()->with('success', env('CRUD_DELETE_SUCCESS_MSG'));
        return redirect()->back()->with('success', env('CRUD_DELETE_ERROR_MSG'));
    }
}
