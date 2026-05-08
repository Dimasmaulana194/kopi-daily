<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->where('is_available', true)->get();
        $categories = Category::all();
        
        return view('menu.index', compact('menus', 'categories'));
    }
}