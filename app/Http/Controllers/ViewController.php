<?php

namespace App\Http\Controllers;
use App\Models\Laravel_Api_Crud;

use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function index()
    {
        return view('api_front');
    }
}
