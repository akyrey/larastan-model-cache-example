<?php

namespace App\Builders;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends Builder<Comment>
 */
final class CommentBuilder extends Builder
{
    public function postId(?int $postId): static
    {
        return $this->when(
            $postId,
            fn (Builder $query): Builder => $query->where('post_id', $postId),
        );
    }
}

