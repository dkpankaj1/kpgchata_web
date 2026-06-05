<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

use App\Models\User;

class Event extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['title', 'slug', 'event_place', 'event_date', 'summary', 'body', 'publish', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('banner')
            ->fit(Manipulations::FIT_CROP, 1200, 800)
            ->nonQueued();
        $this->addMediaConversion('card')
            ->fit(Manipulations::FIT_CROP, 654, 490)
            ->nonQueued();
    }
}
