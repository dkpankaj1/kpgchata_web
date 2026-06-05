<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\RazorPayPayment;

class StudentRegistration extends Model
{
    use HasFactory;
    protected $fillable = ['classname','phone','email','firstname','lastname','fathername','mothername','address','isVerify'];

    public function payment(){
        return $this->hasOne(RazorPayPayment::class);
    }
}
