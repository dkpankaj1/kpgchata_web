<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Http\Requests\UpdateTestimonialRequest;
use App\Models\Testimonial;
use App\Utilities\ImageHandler;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    protected ImageHandler $imageHandler;

    public function __construct()
    {
        $this->imageHandler = new ImageHandler('testimonials');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('admin.testimonial.index', ['testimonials' => Testimonial::all()]);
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
        try {
            return view('admin.testimonial.create');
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
    public function store(StoreTestimonialRequest $request)
    {
        $input = $request->post();
        try {
            if ($request->hasFile('avatar')) {
                $input['avatar'] = $this->imageHandler->upload($request->file('avatar'), 200, 200, true);
            }

            if ($testimonial = Testimonial::create($input)) {
                return  redirect()->route('admin.testimonial.index')->with('success', 'Data create success');
            }
            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\Response
     */
    public function show(Testimonial $testimonial)
    {
        try {
            return view('admin.testimonial.show', ['testimonial' => $testimonial]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\Response
     */
    public function edit(Testimonial $testimonial)
    {
        try {
            return view('admin.testimonial.edit', ['testimonial' => $testimonial]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial)
    {
        $input = $request->post();
        try {
            if ($request->hasFile('avatar')) {
                // Delete old avatar
                if ($testimonial->avatar) {
                    $this->imageHandler->delete($testimonial->avatar);
                }
                // Upload new avatar
                $input['avatar'] = $this->imageHandler->upload($request->file('avatar'), 200, 200, true);
            }

            if ($testimonial->update($input))
                return  redirect()->route('admin.testimonial.index')->with('success', 'Data update success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Testimonial  $testimonial
     * @return \Illuminate\Http\Response
     */
    public function destroy(Testimonial $testimonial)
    {
        try {
            // Delete avatar file
            if ($testimonial->avatar) {
                $this->imageHandler->delete($testimonial->avatar);
            }

            if ($testimonial->delete())
                return  redirect()->route('admin.testimonial.index')->with('success', 'Data delete success');

            return  redirect()->back()->with('error', 'Somthing went wrong');
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
