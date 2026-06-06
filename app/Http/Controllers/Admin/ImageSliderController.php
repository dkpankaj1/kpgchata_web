<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreImageSliderRequest;
use App\Http\Requests\UpdateImageSliderRequest;
use App\Models\ImageSlider;
use App\Utilities\ImageHandler;
use Illuminate\Http\Request;

class ImageSliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return view('admin.image-slider.index', ['imageSliders' => ImageSlider::orderBy('order', 'asc')->paginate(10)]);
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
            return view('admin.image-slider.create');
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
        $imageHandler = new ImageHandler('image-slider');
        $imagePath = $imageHandler->upload($request->file('images'), 966, 425, true);

        if (!$imagePath) {
            return redirect()->back()->with('error', 'Image upload failed.');
        }

        $data = [
            'image'     => $imagePath,
            'order'     => ((int)ImageSlider::max('order') + 1) ?? 0,
            'caption'   => $request->caption ?? null,
            'is_publish' => !isset($request->publish) ? false : true,
        ];

        try {
            if ($imageSlider = ImageSlider::create($data)) {
                return redirect()->route('admin.image-slider.index')->with('success', 'Data Store Success.');
            } else {
                // cleanup uploaded image if model creation fails
                $imageHandler->delete($imagePath);
                return redirect()->back()->with('error', 'Something went wrong');
            }
        } catch (\Exception $e) {
            $imageHandler->delete($imagePath);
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
        try {
            return view('admin.image-slider.show', ['imageSlider' => $imageSlider]);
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
        try {
            return view('admin.image-slider.edit', ['imageSlider' => $imageSlider]);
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
        $data = [
            'caption'   => $request->caption ?? $imageSlider->caption,
            'is_publish' => !isset($request->publish) ? false : ($imageSlider->is_publish ?? true),
        ];

        // handle image upload if new file provided
        if ($request->hasFile('images')) {
            $imageHandler = new ImageHandler('image-slider');
            $imagePath = $imageHandler->upload($request->file('images'), 966, 425, true);
            if ($imagePath) {
                // delete old image
                $imageHandler->delete($imageSlider->image);
                $data['image'] = $imagePath;
            }
        }

        if ($imageSlider->update($data))
            return redirect()->route('admin.image-slider.index')->with('success', 'Data Update Success.');

        return redirect()->back()->with('error', 'Something went wrong');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ImageSlider  $imageSlider
     * @return \Illuminate\Http\Response
     */
    public function destroy(ImageSlider $imageSlider)
    {
        try {
            $imageHandler = new ImageHandler('image-slider');
            if ($imageSlider->delete()) {
                $imageHandler->delete($imageSlider->image);
                return redirect()->back()->with('success', 'Data Delete Success.');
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
            $arr['index_' . $index] = $value;
        }
        return $arr;
    }
}
