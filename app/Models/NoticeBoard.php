<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeBoard extends Model
{
    use HasFactory;
    protected $table = 'notice_boards';

    protected $fillable = ['title', 'slug', 'body', 'document', 'is_publish'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
