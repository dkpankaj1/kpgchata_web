<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeskMsg;
use Illuminate\Http\Request;
use App\Utilities\AppHelper;
use Illuminate\Support\Str;

class DeskMsgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('desk_msg_access');
        try {
            return view('admin.desk.index', ['desks' => DeskMsg::all()]);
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
        AppHelper::checkPermission('desk_msg_create');
        try {
            return view('admin.desk.create');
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
    public function store(Request $request)
    {
        AppHelper::checkPermission('desk_create');
        $request->merge(['slug' => Str::slug($request->desk)]);
        $input = $request->validate([
            'desk'          => ['required','string'],
            'slug'          => ['required','string','unique:desk_msgs,slug'],
            'name'          => ['required','string'],
            'designation'   => ['required','string'],
            'bio'           => ['required','string'],
            'phone'         => ['required','string'],
            'email'         => ['required','string'],
            'experience'    => ['required','string'],
            'since'         => ['required','string'],
            'body'          => ['required','string'],
            'profile'       => ["required", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ]);

        try {

            if ($desk = DeskMsg::create($input)){
                $desk->addMediaFromRequest('profile')->toMediaCollection('profile');
                return redirect()->route('admin.desk.index')->with('success', "Data Create Success");
            }

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DeskMsg  $deskMsg
     * @return \Illuminate\Http\Response
     */
    public function show(DeskMsg $desk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DeskMsg  $deskMsg
     * @return \Illuminate\Http\Response
     */
    public function edit(DeskMsg $desk)
    {
        AppHelper::checkPermission('desk_msg_edit');
        try {
            return view('admin.desk.edit', ['desk' => $desk]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DeskMsg  $deskMsg
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DeskMsg $desk)
    {
        AppHelper::checkPermission('desk_msg_edit');

        $request->merge(['slug' => Str::slug($request->desk)]);

        $input = $request->validate([
            'desk'          => ['required','string'],
            'slug'          => ['required','string','unique:desk_msgs,slug:id'],
            'name'          => ['required','string'],
            'designation'   => ['required','string'],
            'bio'           => ['required','string'],
            'phone'         => ['required','string'],
            'email'         => ['required','string'],
            'experience'    => ['required','string'],
            'since'         => ['required','string'],
            'body'          => ['required','string'],
            'profile'       => ["nullable", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ]);

        try {
            if ($request->hasFile('profile')) {
                $desk->clearMediaCollection('profile');
                $desk->addMediaFromRequest('profile')->toMediaCollection('profile');
            }

            if ($desk->update($input))
                return redirect()->route('admin.desk.index')->with('success', "Data Update Success");

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DeskMsg  $deskMsg
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeskMsg $desk)
    {
       
    }
}
