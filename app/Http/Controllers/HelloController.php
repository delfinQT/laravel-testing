<?php

namespace App\Http\Controllers;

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
