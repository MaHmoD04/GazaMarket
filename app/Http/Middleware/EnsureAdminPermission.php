<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminPermission
{
    /** perm:approve لصلاحية محددة، و perm:owner للأدمن الأساسي وحده */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        $allowed = $permission === 'owner' ? $user?->isOwner() : $user?->hasPermission($permission);
        abort_unless((bool) $allowed, 403, 'ليست لديك صلاحية لهذا الإجراء.');

        return $next($request);
    }
}
