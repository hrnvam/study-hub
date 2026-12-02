<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

/**
 * Ролі та коментарі:
 *  - автор коментаря може його редагувати й видаляти;
 *  - tutor модерує: видаляє будь-які коментарі під своїми уроками;
 *  - admin редагує й видаляє будь-які коментарі.
 */
class CommentPolicy
{
    public function create(User $user): bool
    {
        // Коментувати може кожен, хто увійшов, незалежно від ролі
        return true;
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->isAdmin() || $user->id === $comment->user_id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $this->update($user, $comment)
            || ($user->hasRole('tutor') && $user->id === $comment->post->user_id);
    }
}
