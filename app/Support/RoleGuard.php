<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Exceptions\HttpResponseException;

class RoleGuard
{
    public static function ensure(array|string $roles): void
    {
        $user = Auth::user();
        if (!$user) {
            throw new HttpResponseException(redirect()->route('login'));
        }
        $roles = array_map(fn($r) => strtolower(trim((string)$r)), (array) $roles);
        $userRole = strtolower(trim((string) $user->role));
        if (!in_array($userRole, $roles, true)) {
            abort(403);
        }
    }
}
