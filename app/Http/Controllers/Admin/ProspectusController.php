<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prospectus;
use App\Utilities\AppHelper;

class ProspectusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('prospectus_access');
        return view('admin.prospectus.index', ['prospectuses' => Prospectus::latest()->paginate(10)]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        AppHelper::checkPermission('prospectus_create');
        return view('admin.prospectus.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        AppHelper::checkPermission('prospectus_create');

        $request->merge(['slug' => $request->title]);

        $input = $request->validate([
            'title'         => ['required', 'string'],
            'slug'         => ['required', 'unique:prospectuses,slug'],
            'description'   => ['required', 'string'],
            'pdf'           => ["required", "max:2048"]
        ]);

        try {

            if ($prospectu = Prospectus::create($input)) {
                $prospectu->addMediaFromRequest('pdf')->toMediaCollection('pdf');
                return redirect()->route('admin.prospectus.index')->with('success', "Data Create Success");
            }

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Faculty  $prospectu
     * @return \Illuminate\Http\Response
     */
    public function show(Prospectus $prospectu)
    {
        AppHelper::checkPermission('prospectus_access');
        return view('admin.prospectus.sjow', ['prospectus' => $prospectu]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Faculty  $faculty
     * @return \Illuminate\Http\Response
     */
    public function edit(Prospectus $prospectu)
    {
        AppHelper::checkPermission('prospectus_edit');
        return view('admin.prospectus.edit', ['prospectus' => $prospectu]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Faculty  $faculty
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Prospectus $prospectu)
    {
        AppHelper::checkPermission('prospectus_edit');

        $request->merge(['slug' => $request->title]);
       
        $input = $request->validate([
            'title'         => ['required', 'string'],
            'slug'         => ['required', 'unique:prospectuses,slug:id'],
            'description'   => ['required', 'string'],
            'pdf'           => ["nullable", "max:2048"]
        ]);

        try {
            if ($request->hasFile('pdf')) {
                $prospectu->clearMediaCollection('pdf');
                $prospectu->addMediaFromRequest('pdf')->toMediaCollection('pdf');
            }

            if ($prospectu->update($input))
                return redirect()->route('admin.prospectus.index')->with('success', "Data Update Success");

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Faculty  $faculty
     * @return \Illuminate\Http\Response
     */
    public function destroy(Prospectus $prospectu)
    {
        AppHelper::checkPermission('prospectus_delete');

        try {
            if ($prospectu->delete())
                return redirect()->back()->with('success', 'Data Delete Success!!');
            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
        
    }
}
