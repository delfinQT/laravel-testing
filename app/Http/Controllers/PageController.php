<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('about');
    }

    public function team(): View
    {
        $members = [
            'Kenneth Pogi',
            'Allen Kalbo',
            '<b>Jeo Ong</b>',
        ];

        return view('team', ['members' => $members]);
    }
}
