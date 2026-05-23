<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comic;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(){

        $comic = Comic::with(['tags', 'user', 'category'])->latest()->first();


        $topCategories = Category::withCount('comics')
            ->orderBy('comics_count', 'desc')
            ->take(5)
            ->get();
        return view('welcome', compact('topCategories',  'comic'));
    }
}
