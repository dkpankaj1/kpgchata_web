<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use App\Utilities\AppHelper;

class AboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AboutUs  $aboutUs
     * @return \Illuminate\Http\Response
     */
    public function show(AboutUs $aboutUs)
    {
        //
    }

    /**
     * Summary of edit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit()
    {
        AppHelper::checkPermission('aboutus_edit');
        return view('admin.aboutus.about', ['aboutus' => AboutUs::where(['page_name' => 'about'])->first()]);
    }

    /**
     * Summary of update
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function update(Request $request)
    {
        AppHelper::checkPermission('aboutus_edit');

        $input = $request->validate([
            'heading'       => "required",
            'subheading'    => "nullable",
            'body'          => "required",
            'sideimage'     => ["nullable", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ]);

        try {
            $about = AboutUs::where(['page_name' => 'about'])->first();

            if ($request->hasFile('sideimage')) {
                $about->clearMediaCollection('side-image');
                $about->addMediaFromRequest('sideimage')->toMediaCollection('side-image');
            }

            if ($about->update($input))
                return redirect()->back()->with('success', "Data Update Success");

            return redirect()->back()->with('error', "Something went wrong");
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AboutUs  $aboutUs
     * @return \Illuminate\Http\Response
     */
    public function destroy(AboutUs $aboutUs)
    {
        //
    }
}
