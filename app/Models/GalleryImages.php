<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


class GalleryImages extends Model implements HasMedia
{
    use HasFactory,InteractsWithMedia;

    protected $fillable = ['gallery_id'];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')
            ->fit(Manipulations::FIT_CROP, 250, 250)
            ->nonQueued();

        $this->addMediaConversion('thumb_small')
            ->fit(Manipulations::FIT_CROP, 50, 50)
            ->nonQueued();
    }
}
