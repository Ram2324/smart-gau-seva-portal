<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $verified = true;

        if ($user->role === 'gaushala') {
            $verified = $user->gaushala && $user->gaushala->verified;
        } elseif ($user->role === 'vet') {
            $verified = $user->veterinarian && $user->veterinarian->verified;
        } elseif ($user->role === 'volunteer') {
            $verified = $user->volunteer && $user->volunteer->verified;
        }

        if (!$verified) {
            return redirect()->route('pending-verification');
        }

        return $next($request);
    }
}