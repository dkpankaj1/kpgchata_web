<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFectRequest;
use App\Http\Requests\UpdateFectRequest;
use App\Models\Fect;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;

class FectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('fect_access');
        try {
            return view('admin.fect.index', ['fects' => Fect::all()]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        AppHelper::checkPermission('fect_create');
        try {
            return view('admin.fect.create');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreFectRequest $request)
    {
        $input = $request->post();
        try {
            if (Fect::create($input))
                return  redirect()->route('admin.fects.index')->with('success', 'Data create success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Fect  $fect
     * @return \Illuminate\Http\Response
     */
    public function show(Fect $fect)
    {
        AppHelper::checkPermission('fect_access');
        try {
            return view('admin.fect.show',['fect' => $fect]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Fect  $fect
     * @return \Illuminate\Http\Response
     */
    public function edit(Fect $fect)
    {
        AppHelper::checkPermission('fect_create');
        try {
            return view('admin.fect.edit',['fect' => $fect]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Fect  $fect
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFectRequest $request, Fect $fect)
    {
        $input = $request->post();
        try {
            if ($fect->update($input))
                return  redirect()->route('admin.fects.index')->with('success', 'Data update success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Fect  $fect
     * @return \Illuminate\Http\Response
     */
    public function destroy(Fect $fect)
    {
        try {
            if ($fect->delete())
                return  redirect()->route('admin.fects.index')->with('success', 'Data delete success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
