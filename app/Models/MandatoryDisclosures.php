<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MandatoryDisclosures extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'description',
        'document',
        'is_publish',
    ];

    protected $casts = [
        'is_publish' => 'boolean',
    ];
}
