<?php

namespace App\Models;

use App\Builders\CommentBuilder;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Model;

#[UseEloquentBuilder(CommentBuilder::class)]
/**
 * @mixin IdeHelperComment
 */
class Comment extends Model
{
    // If you comment this, you don't get any error running `composer stan`
    use Cachable;
}
