<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;

class HomeController extends Controller
{
    public function index()
    {
        $tanaman = Tanaman::ringkas()->latest()->get();

        return view('home', compact('tanaman'));
    }
}
