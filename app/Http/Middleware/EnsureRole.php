<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user, 403, 'هذه الصفحة تحتاج تسجيل الدخول.');

        if (! $user->isActive()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'حسابك '.account_status_word($user->account_status).' — تواصل مع إدارة المنصة.',
            ]);
        }

        abort_unless($user->hasRole(...$roles), 403, 'هذه الصفحة غير متاحة لنوع حسابك.');

        return $next($request);
    }
}
