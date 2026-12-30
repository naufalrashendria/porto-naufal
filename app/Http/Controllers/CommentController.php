<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request): RedirectResponse
    {
        $photo = $request->file('photo');

        Comment::create([
            'name' => $request->validated('comment_name'),
            'body' => $request->validated('comment'),
            'photo' => $photo ? "data:{$photo->getMimeType()};base64,".base64_encode($photo->getContent()) : null,
        ]);

        return redirect('/#comment-form')->with('comment_sent', true);
    }
}
