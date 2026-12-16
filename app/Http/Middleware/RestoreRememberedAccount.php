<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class RestoreRememberedAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() && $request->hasCookie('atelier_remember_user')) {
            $userId = (int) $request->cookie('atelier_remember_user');

            if ($userId > 0) {
                $user = User::find($userId);

                if ($user) {
                    Auth::login($user, true);
                } else {
                    Cookie::queue(Cookie::forget('atelier_remember_user'));
                }
            }
        }

        return $next($request);
    }
}