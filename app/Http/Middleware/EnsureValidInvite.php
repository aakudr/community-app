<?php

namespace App\Http\Middleware;

use App\Models\Invite;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidInvite
{
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        $token = $request->route('token');

        $invite = Invite::query()->where('token', $token)->first();

        if (! $invite || ! $invite->isValid()) {
            return response()
                ->view('auth.invalid-invite', [], Response::HTTP_GONE);
        }

        return $next($request);
    }
}
