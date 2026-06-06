<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AboutUs extends Model
{
    use HasFactory;
    protected $table = "home_page_intros";
    protected $fillable = ['page_name', 'heading', 'subheading', 'body', 'image'];
    // image dimension :533, 708

    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : asset('static/techwizi_fi.png');
    }
}
