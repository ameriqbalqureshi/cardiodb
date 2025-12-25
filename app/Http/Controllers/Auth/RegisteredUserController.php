<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'professional_role_id' => ['required', 'exists:professional_roles,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'professional_role_id' => $request->professional_role_id,
        ]);

        // Assign default user role to new users (Spatie permission role)
        $user->assignRole('user');

        // Create profile for the user
        $user->profile()->create([
            'display_name' => $request->name,
        ]);

        event(new Registered($user));

        // Don't auto-login - user must verify email first
        // Auth::login($user);

        return redirect(route('login'))->with('status', 'Registration successful! Please check your email to verify your account.');
    }
}
