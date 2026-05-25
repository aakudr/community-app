<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(string $token): View
    {
        $invite = Invite::query()->valid()->where('token', $token)->firstOrFail();

        return view('auth.register', [
            'invite' => $invite,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'exists:invites,token'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $invite = Invite::query()->where('token', $validated['token'])->firstOrFail();

        if (! $invite->isValid()) {
            return redirect()->route('register.invite', ['token' => $invite->token]);
        }

        if ($invite->email !== strtolower($validated['email'])) {
            return back()
                ->withErrors([
                    'email' => 'The invite email does not match this registration.',
                ])
                ->onlyInput('name', 'email');
        }

        DB::transaction(function () use ($validated, $invite): void {
            User::query()->create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'password' => $validated['password'],
            ]);

            $invite->forceFill([
                'used_at' => now(),
            ])->save();
        });

        return redirect()->route('login')->with('status', 'Account created. You can now sign in.');
    }
}
