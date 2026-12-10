<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin access follows the signed-in Steam account: it survives the session expiring
 * while the "remember me" Steam login lives on, and a different Steam account never
 * inherits someone else's admin session.
 */
class SyncSteamAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $steamId = $request->user()?->steam_id;
        $guard = Auth::guard('admin');
        $current = $guard->user();

        // Password admins without a linked Steam account are left alone.
        if ($steamId && (!$current || ($current->steam_id && $current->steam_id !== $steamId))) {
            $admin = Admin::where('steam_id', $steamId)->first();

            if ($admin) {
                $guard->login($admin);
            } elseif ($current) {
                $guard->logout();
            }
        }

        return $next($request);
    }
}
