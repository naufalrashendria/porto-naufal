<?php

namespace App\Models;

use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'body', 'photo'])]
class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory;
}
