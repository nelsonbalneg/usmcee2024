<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class UpdateLastSeen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $cutoff = now()->subMinutes(5);

        if ($user && (!$user->last_seen || Carbon::parse($user->last_seen)->lte($cutoff))) {
            // Recheck in SQL so concurrent requests cannot all write the timestamp.
            $user->newQuery()->whereKey($user->getKey())
                ->where(function ($query) use ($cutoff) {
                    $query->whereNull('last_seen')->orWhere('last_seen', '<=', $cutoff);
                })
                ->update(['last_seen' => now()]);
        }
        return $next($request);
    }
}
