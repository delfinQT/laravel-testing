<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HelloController extends Controller
{
    public function index(): View
    {
        return view('hello', ['name' => 'Kenneth Pogi']);
    }

    public function name(string $name): View
    {
        return view('hello', ['name' => $name]);
    }
}
