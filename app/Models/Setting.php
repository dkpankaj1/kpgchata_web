<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'email',
        'phone',
        'address',
        'office_hour',
        'working_hours',
        'our_location',
        'meta_title',
        'meta_description',
        'meta_keyword',
    ];

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset($this->logo) : asset('static/techwizi_logo.png');
    }
    public function getFaviconUrlAttribute()
    {
        return $this->favicon ? asset($this->favicon) : asset('static/techwizi_fi.png');
    }
}
