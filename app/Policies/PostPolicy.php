<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Поки що урок може створити будь-який користувач, що увійшов.
     * Обмеження за ролями (tutor, admin) додамо окремим кроком.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Редагувати урок може лише його автор.
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->update($user, $post);
    }
}
