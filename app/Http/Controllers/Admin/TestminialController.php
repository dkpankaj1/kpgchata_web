<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestmonialRequest;
use App\Http\Requests\UpdateTestmonialRequest;
use App\Models\Testmonial;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;

class TestminialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('testmonial_access');
        try {
            return view('admin.testmonial.index', ['testmonials' => Testmonial::all()]);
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
        AppHelper::checkPermission('testmonial_create');
        try {
            return view('admin.testmonial.create');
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
    public function store(StoreTestmonialRequest $request)
    {
        $input = $request->post();
        try {
            if ($testmonial = Testmonial::create($input)) {
                $testmonial->addMediaFromRequest('avatar')->toMediaCollection('avatar');
                return  redirect()->route('admin.testmonial.index')->with('success', 'Data create success');
            }
            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Testmonial  $testmonial
     * @return \Illuminate\Http\Response
     */
    public function show(Testmonial $testmonial)
    {
        AppHelper::checkPermission('testmonial_access');
        try {
            return view('admin.testmonial.show', ['testmonial' => $testmonial]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Testmonial  $testmonial
     * @return \Illuminate\Http\Response
     */
    public function edit(Testmonial $testmonial)
    {
        AppHelper::checkPermission('testmonial_edit');
        try {
            return view('admin.testmonial.edit', ['testmonial' => $testmonial]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Testmonial  $testmonial
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTestmonialRequest $request, Testmonial $testmonial)
    {
        $input = $request->post();
        try {
            if ($request->has('avatar')) {
                $testmonial->clearMediaCollection('avatar');
                $testmonial->addMediaFromRequest('avatar')->toMediaCollection('avatar');
            }

            if ($testmonial->update($input))
                return  redirect()->route('admin.testmonial.index')->with('success', 'Data update success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Testmonial  $testmonial
     * @return \Illuminate\Http\Response
     */
    public function destroy(Testmonial $testmonial)
    {
        AppHelper::checkPermission('testmonial_delete');
        try {
            if ($testmonial->delete())
                return  redirect()->route('admin.testmonial.index')->with('success', 'Data delete success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
