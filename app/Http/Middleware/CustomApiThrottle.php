<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class CustomApiThrottle
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  int $maxAttempts Max attempts allowed
     * @param  int $decayMinutes Time window in minutes
     */
    public function handle(Request $request, Closure $next, $maxAttempts = 5, $decayMinutes = 1): Response
    {
        // Rate limiting key ko IP address aur full URL se banaya jaata hai.
        $key = sha1($request->ip() . $request->fullUrl());

        // 1. Check agar limit cross ho gayi hai (Sirf 2 arguments: key aur maxAttempts)
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);

           
            return response()->json([
                'status' => false,
                'message' => 'too many requests. please try again after some time.',
                'retry_after' => $seconds,
            ], 429); // 429 Too Many Requests
        }
        RateLimiter::hit($key, $decayMinutes * 60);

        return $next($request);
    }
}