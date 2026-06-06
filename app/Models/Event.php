<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use App\Models\User;

class Event extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['title', 'slug', 'event_place', 'event_date', 'summary', 'body', 'image', 'is_publish'];

    public function getImageUrlAttribute()
    {
        return asset($this->image);
    }
}
