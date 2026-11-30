<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // Нові користувачі реєструються як студенти; tutor і admin призначаються окремо.
        $user = User::create([
            ...$request->validated(),
            'role_id' => Role::where('name', 'student')->value('id'),
        ]);

        $user->profile()->create();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('posts.index')->with('status', 'Welcome to StudyHub, '.$user->name.'!');
    }
}
