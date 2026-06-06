<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Utilities\ImageHandler;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImages::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Gallery $gallery) {
            $imageHandler = new ImageHandler('gallery-images');

            foreach ($gallery->images as $image) {
                if ($image->image) {
                    $imageHandler->delete($image->image);
                }
                $image->delete();
            }
        });
    }
}
