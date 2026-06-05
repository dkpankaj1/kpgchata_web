<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestoreImageSliderRequest;
use App\Http\Requests\StoreImageSliderRequest;
use App\Http\Requests\UpdateImageSliderRequest;
use App\Models\ImageSlider;
use App\Models\User;
use Illuminate\Http\Request;


use App\Utilities\AppHelper;
use Illuminate\Support\Facades\Auth;

class ImageSliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('image_slider_access');
        try {
            return view('admin.imageslider.index', ['imageSliders' => ImageSlider::orderBy('order', 'asc')->paginate(10)]);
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
        AppHelper::checkPermission('image_slider_create');
        try {
            return view('admin.imageslider.create');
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
    public function store(StoreImageSliderRequest $request)
    {
        // prepare data 
        $data = [
            'order'     => ((int)ImageSlider::max('order') + 1) ?? 0,
            'caption'   => $request->caption ?? NULL,
            'publish'   => !isset($request->publish) ? NULL : time(),
            'user_id'   => Auth::user()->id
        ];

        try {
            if ($imageSlider = ImageSlider::create($data)) {
                $imageSlider->addMediaFromRequest('images')->toMediaCollection('image-slider');
                return  redirect()->route('admin.image-slider.index')->with('success', 'Data Update Success.');
            } else {
                return  redirect()->back()->with('error', 'Somthing went wrong');
            }
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ImageSlider  $imageSlider
     * @return \Illuminate\Http\Response
     */
    public function show(ImageSlider $imageSlider)
    {
        AppHelper::checkPermission('image_slider_access');
        try {
            return view('admin.imageslider.show' , ['imageSlider' => $imageSlider]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ImageSlider  $imageSlider
     * @return \Illuminate\Http\Response
     */
    public function edit(ImageSlider $imageSlider)
    {
        AppHelper::checkPermission('image_slider_edit');
        try {
            return view('admin.imageslider.edit', ['imageSlider' => $imageSlider]);
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ImageSlider  $imageSlider
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateImageSliderRequest $request, ImageSlider $imageSlider)
    {
        // try {
            // prepare data
            $data = [
                'caption'   => $request->caption ?? $imageSlider->caption,
                'publish'   => !isset($request->publish) ? NULL : ($imageSlider->publish ?? time())
            ];

            if ($imageSlider->update($data))
                return  redirect()->route('admin.image-slider.index')->with('success', 'Data Update Success.');

            return  redirect()->back()->with('error', 'Something went wrong');
        // } catch (\Exception $e) {
        //     abort(404, $e);
        // }
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ImageSlider  $imageSlider
     * @return \Illuminate\Http\Response
     */
    public function destroy(ImageSlider $imageSlider)
    {
        AppHelper::checkPermission('image_slider_delete');
        try {
            if ($imageSlider->delete()) {
                return  redirect()->back()->with('success', 'Data Delete Success.');
            } else {
                return  redirect()->back()->with('error', 'Something went wrong');
            }
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            "order"    => "required|array",
        ]);
        $arr = [];
        foreach ($request->order as $index => $value) {
            $imageSlider = ImageSlider::find($value)->update(['order' => $index]);
            $arr['index_'.$index] = $value;
        }
        return $arr;
    }
}
