<?php

namespace App\Http\Controllers;
use App\Models\Comic;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Comic $comic) {
        $request->validate(['body' => 'required|string|max:1000']);

        $comic->comments()->create([            // via comments(), gaan we een nieuwe rij maken in comments met comic_id, user_id en body wat een nieuwe comment maakt onder een post
            'user_id' => auth()->id(),
            'body'    => $request->body,
        ]);

        return back();
    }

    public function destroy(Comic $comic, Comment $comment)
    {
        $comment->delete();
        return back();
    }
}
