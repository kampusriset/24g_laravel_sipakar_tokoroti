<?php

namespace App\Http\Controllers;

class TestController extends Controller
{
    public function index()
{
    dd([
        'auth' => auth()->check(),
        'role' => auth()->user()->role,
        'email' => auth()->user()->email,
    ]);
}
    }
