<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    public function viewAny(?User $user): bool
    {
        // semua orang (termasuk guest non-login) bisa lihat list published (di controller difilter)
        return true;
    }

    public function view(?User $user, Post $post): bool
    {
        return $post->status === 'published' || ($user && ($user->isAdmin() || $user->id === $post->user_id));
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAuthor();
    }

    public function update(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->id === $post->user_id;
    }
}

