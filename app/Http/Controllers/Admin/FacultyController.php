<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;
use App\Utilities\AppHelper;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('faculty_access');
        return view('admin.faculty.index', ['facultys' => Faculty::latest()->paginate(10)]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        AppHelper::checkPermission('faculty_create');
        return view('admin.faculty.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        AppHelper::checkPermission('faculty_create');
        $input = $request->validate([
            'name'          => ['required', 'string'],
            'designation'   => ['required', 'string'],
            'bio'           => ['required', 'string'],
            'phone'         => ['required', 'string'],
            'email'         => ['required', 'string'],
            'experience'    => ['required', 'string'],
            'since'         => ['required', 'string'],
            'profile'       => ["required", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ]);

        try {

            if ($faculty = Faculty::create($input)) {
                $faculty->addMediaFromRequest('profile')->toMediaCollection('profile',);
                return redirect()->route('admin.faculty.index')->with('success', "Data Create Success");
            }

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Faculty  $faculty
     * @return \Illuminate\Http\Response
     */
    public function show(Faculty $faculty)
    {
        AppHelper::checkPermission('faculty_access');
        return view('admin.faculty.show', ['faculty' => $faculty]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Faculty  $faculty
     * @return \Illuminate\Http\Response
     */
    public function edit(Faculty $faculty)
    {
        AppHelper::checkPermission('faculty_edit');
        return view('admin.faculty.edit', ['faculty' => $faculty]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Faculty  $faculty
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Faculty $faculty)
    {
        AppHelper::checkPermission('faculty_edit');

        $input = $request->validate([
            'name'          => ['required','string'],
            'designation'   => ['required','string'],
            'bio'           => ['required','string'],
            'phone'         => ['required','string'],
            'email'         => ['required','string'],
            'experience'    => ['required','string'],
            'since'         => ['required','string'],
            'profile'       => ["nullable", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ]);

        try {
            if ($request->hasFile('profile')) {
                $faculty->clearMediaCollection('profile');
                $faculty->addMediaFromRequest('profile')->toMediaCollection('profile');
            }

            if ($faculty->update($input))
                return redirect()->route('admin.faculty.index')->with('success', "Data Update Success");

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
    public function destroy(Faculty $faculty)
    {
        AppHelper::checkPermission('faculty_delete');

        try {
            if ($faculty->delete())
                return redirect()->back()->with('success', 'Data Delete Success!!');
            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
        
    }
}
