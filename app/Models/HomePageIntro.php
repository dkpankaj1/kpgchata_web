<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePageIntro extends Model
{
    use HasFactory;
    protected $fillable = ['page_name','heading','subheading','body'];
}
