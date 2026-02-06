<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function update(User $user, Comment $comment): bool
    {
        // Owner can modify own comment OR Admin can moderate
        return $user->id === $comment->user_id || $user->isAdmin();
    }

    public function delete(User $user, Comment $comment): bool
    {
        // Owner can delete own comment OR Admin can moderate
        return $user->id === $comment->user_id || $user->isAdmin();
    }
}
