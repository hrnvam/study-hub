<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(User $user): View
    {
        $user->load([
            'role',
            'profile',
            'posts' => fn ($query) => $query->with('category')->withCount(['comments', 'likes'])->latest(),
            'comments' => fn ($query) => $query->with('post')->latest(),
        ]);

        return view('users.show', compact('user'));
    }
}
