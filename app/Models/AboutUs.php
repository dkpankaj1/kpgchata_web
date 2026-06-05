<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AboutUs extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    protected $table = "home_page_intros";
    protected $fillable = ['page_name','heading', 'subheading', 'body'];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('side-image')
            ->fit(Manipulations::FIT_CROP, 533, 708)
            ->nonQueued();
    }
}