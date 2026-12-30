<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactMessageController;
use App\Models\Comment;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        // shortcut: only the newest 50 are listed, add pages when there are more worth reading
        'comments' => Comment::latest('id')->limit(50)->get(),
        'commentCount' => Comment::count(),
    ]);
});

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::post('/comments', [CommentController::class, 'store'])
    ->middleware('throttle:comment')
    ->name('comments.store');
