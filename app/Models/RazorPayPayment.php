<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RazorPayPayment extends Model
{
    use HasFactory;
    protected $fillable = ['order_id','amount','status','student_registration_id'];
    
    public function student(){
        return $this->belongsTo(StudentRegistration::class);
    }
}
