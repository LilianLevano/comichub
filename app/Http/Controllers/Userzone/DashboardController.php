<?php

namespace App\Http\Controllers\Userzone;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('userzone.dashboard', [
            'usersCount'      => \App\Models\User::count(),
            'comicsCount'     => \App\Models\Comic::count(),
            'categoriesCount' => \App\Models\Category::count(),
            'faqsCount'       => \App\Models\Faq::count(),
            'commentsCount'   => \App\Models\Comment::count(),
            'tagsCount' => Tag::count(),

        ]);
    }
}
