<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class ExampleController extends Controller
{
    public function __invoke()
    {
        // This is when you get the error: `Call to an undefined method Illuminate\Database\Eloquent\Builder<App\Models\Comment>::postId()`
        Comment::query()->postId(1)->get();

        return 'Hello, World!';
    }
}
