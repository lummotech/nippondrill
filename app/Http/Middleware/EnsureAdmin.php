<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_admin) {
            Auth::logout();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akses halaman Admin hanya diperuntukkan bagi akun Developer.']);
        }

        return $next($request);
    }
}
