<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: UpdateLastSeen
 * 
 * This middleware updates the 'last_seen_at' timestamp of the authenticated user
 * on each request. It ensures that the system keeps track of when a user was last active.
 * 
 * Usage:
 * Apply this middleware to routes or globally to automatically update 
 * 'last_seen_at' for authenticated users.
 * 
 * @package App\Http\Middleware
 * @author Mehedi
 * @version 1.0
 */

class UpdateLastSeen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            auth()->user()->update([
                'last_seen_at' => now()
            ]);
        }
        return $next($request);
    }
}

// use Closure;
// use Illuminate\Http\Request;

// class UpdateLastSeen
// {
//     public function handle(Request $request, Closure $next)
//     {
//         if (auth()->check()) {
//             auth()->user()->update([
//                 'last_seen_at' => now()
//             ]);
//         }

//         return $next($request);
//     }
// }
