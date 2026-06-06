<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\Images\StoreGalleryImagesRequest;
use App\Http\Requests\Gallery\Images\UpdateGalleryImagesRequest;
use App\Models\Gallery;
use App\Models\GalleryImages;
use App\Utilities\ImageHandler;
use Illuminate\Support\Facades\DB;

class GalleryImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $images = GalleryImages::with('gallery')->latest()->get();
        return view('admin.gallery.images.index', compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $galleries = Gallery::orderBy('name')->get();
        return view('admin.gallery.images.create', compact('galleries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGalleryImagesRequest $request)
    {
        $imageHandler = new ImageHandler('gallery-images');

        try {
            $imagePath = $imageHandler->upload($request->file('images'), 1200, 800, true);

            if (!$imagePath) {
                return back()->withInput()->with('error', 'Failed to upload image.');
            }

            $galleryImage = GalleryImages::create([
                'gallery_id' => $request->gallery_id,
                'image'      => $imagePath,
            ]);

            return redirect()
                ->route('admin.gallery.show', $galleryImage->gallery_id)
                ->with('success', 'Image uploaded successfully.');
        } catch (\Exception $e) {
            if (isset($imagePath)) {
                $imageHandler->delete($imagePath);
            }
            return back()->withInput()->with('error', 'Failed to upload: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(GalleryImages $gallery_image)
    {
        $gallery_image->load('gallery');
        return view('admin.gallery.images.show', compact('gallery_image'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GalleryImages $gallery_image)
    {
        $galleries = Gallery::orderBy('name')->get();
        return view('admin.gallery.images.edit', compact('gallery_image', 'galleries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGalleryImagesRequest $request, GalleryImages $gallery_image)
    {
        $imageHandler = new ImageHandler('gallery-images');

        try {
            DB::beginTransaction();

            $data = ['gallery_id' => $request->gallery_id];

            if ($request->hasFile('images')) {
                // Delete old image
                if ($gallery_image->image) {
                    $imageHandler->delete($gallery_image->image);
                }

                $imagePath = $imageHandler->upload($request->file('images'), 1200, 800, true);
                if (!$imagePath) {
                    DB::rollBack();
                    return back()->withInput()->with('error', 'Failed to upload new image.');
                }
                $data['image'] = $imagePath;
            }

            $gallery_image->update($data);
            DB::commit();

            return redirect()
                ->route('admin.gallery.show', $gallery_image->gallery_id)
                ->with('success', 'Image updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GalleryImages $gallery_image)
    {
        try {
            $galleryId = $gallery_image->gallery_id;
            $imageHandler = new ImageHandler('gallery-images');

            DB::beginTransaction();

            if ($gallery_image->image) {
                $imageHandler->delete($gallery_image->image);
            }
            $gallery_image->delete();

            DB::commit();

            return redirect()
                ->route('admin.gallery.show', $galleryId)
                ->with('success', 'Image deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete image: ' . $e->getMessage());
        }
    }
}
