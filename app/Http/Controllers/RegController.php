<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegController extends Controller
{
    function index()
    {
        return view('reg_log.registration');
    }
}
