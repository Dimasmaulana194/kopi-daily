<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMenus = Menu::where('is_available', true)->where('is_featured', true)->take(3)->get();
        return view('home', compact('featuredMenus'));
    }
}

