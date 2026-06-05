<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademySession extends Model
{
    use HasFactory;
    protected $fillable = ['academy_session'];

    public function bsetStudents(){
        return $this->hasMany(BestStudent::class);
    }
}
