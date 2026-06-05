<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\Images\StoreGalleryImagesRequest;
use App\Http\Requests\Gallery\Images\UpdateGalleryImagesRequest;
use App\Models\Gallery;
use App\Models\GalleryImages;
use App\Utilities\AppHelper;
use Illuminate\Http\Request;

class GalleryImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        AppHelper::checkPermission('gallery_images_access');
        return view('admin.gallery.images.index',['images' =>GalleryImages::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        AppHelper::checkPermission('gallery_images_create');
        return view('admin.gallery.images.create',['galleries' => Gallery::all()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreGalleryImagesRequest $request)
    {
        try{
            $gallery_image = GalleryImages::create($request->post());
            $gallery_image->addMediaFromRequest('images')->toMediaCollection('image-gallery');

            return back()->with('success','Data Create Success');

        }catch(\Exception $e){
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\GalleryImages  $galleryImages
     * @return \Illuminate\Http\Response
     */
    public function show(GalleryImages $gallery_image)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GalleryImages  $galleryImages
     * @return \Illuminate\Http\Response
     */
    public function edit(GalleryImages $gallery_image)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GalleryImages  $galleryImages
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateGalleryImagesRequest $request, GalleryImages $gallery_image)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GalleryImages  $galleryImages
     * @return \Illuminate\Http\Response
     */
    public function destroy(GalleryImages $gallery_image)
    {

        AppHelper::checkPermission('gallery_images_delete');
        try {
            if ($gallery_image->delete()) {
                return  redirect()->back()->with('success', 'Data Delete Success.');
            } else {
                return  redirect()->back()->with('error', 'Something went wrong');
            }
        } catch (\Exception $e) {
            return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
