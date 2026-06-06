<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Utilities\ImageHandler;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    protected ImageHandler $imageHandler;

    public function __construct()
    {
        $this->imageHandler = new ImageHandler('about');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {}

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

        return view('admin.about-us.about', ['aboutus' => AboutUs::where(['page_name' => 'about'])->first()]);
    }

    /**
     * Summary of update
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function update(Request $request)
    {
        $input = $request->validate([
            'heading'       => "required",
            'subheading'    => "nullable",
            'body'          => "required",
            'sideimage'     => ["nullable", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ]);

        try {
            $about = AboutUs::where(['page_name' => 'about'])->first();

            if ($request->hasFile('sideimage')) {
                if ($about->image) {
                    $this->imageHandler->delete($about->image);
                }
                $input['image'] = $this->imageHandler->upload($request->file('sideimage'), 533, 708, true);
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
