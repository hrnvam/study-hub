<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

/**
 * Ролі та уроки:
 *  - student: лише читає й коментує;
 *  - tutor:   публікує уроки, редагує й видаляє лише свої;
 *  - admin:   публікує, редагує й видаляє будь-які уроки.
 */
class PostPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('tutor', 'admin');
    }

    public function update(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->update($user, $post);
    }
}
