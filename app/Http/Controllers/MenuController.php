<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function income()
    {
        return view('income');
    }

    public function expenses()
    {
        return view('expenses');
    }

    public function reports()
    {
        return view('reports');
    }
}
