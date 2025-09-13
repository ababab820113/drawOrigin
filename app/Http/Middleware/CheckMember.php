<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMember
{
    public function handle(Request $request, Closure $next): Response
    {
        if (empty(session()->get("memberId"))) {
            return redirect("/");
            exit;
        }

        return $next($request);
    }


    // public function handle($request, \Closure $next)
    // {
    //     if (!\Illuminate\Support\Facades\Auth::check()) {
    //         return $request->expectsJson()
    //             ? response()->json(['message' => 'Unauthenticated.'], 401)
    //             : redirect()->guest(route('member.login.form'));
    //     }
    //     return $next($request);
    // }
}
