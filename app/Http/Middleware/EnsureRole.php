<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi route berdasarkan role.
 * Pemakaian: ->middleware('role:admin')  atau  ->middleware('role:admin,operator')
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Role Anda ('.$user->role_label.') tidak memiliki hak akses untuk halaman atau aksi ini.');
        }

        return $next($request);
    }
}
