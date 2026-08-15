<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $skills = ['PHP', 'Laravel', 'Flutter', 'MySQL'];
        return view('home', ['name' => 'Eman', 'skills' => $skills]);
    }

    public function about()
    {
        return view('about');
    }
}