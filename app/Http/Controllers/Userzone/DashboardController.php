<?php

namespace App\Http\Controllers\Userzone;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\User;
use App\Models\Comic;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('userzone.dashboard', [
            'usersCount'      => User::count(),
            'comicsCount'     => Comic::count(),
            'categoriesCount' => Category::count(),
            'faqsCount'       => Faq::count(),
            'commentsCount'   => Comment::count(),
            'tagsCount'       => Tag::count(),

        ]);
    }
}
