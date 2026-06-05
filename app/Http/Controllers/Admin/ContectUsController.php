<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContectUs;

class ContectUsController extends Controller
{
    public function index(){
        return view('admin.contectus.index',['querys' => ContectUs::latest()->paginate(10)]);
    }
    public function show(ContectUs $query){
        return view('admin.contectus.show',['query' => $query]);
    }
}
