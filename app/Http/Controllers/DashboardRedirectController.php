<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $role = $request->user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'gaushala' => redirect()->route('gaushala.dashboard'),
            'vet' => redirect()->route('vet.dashboard'),
            'volunteer' => redirect()->route('volunteer.dashboard'),
            default => redirect()->route('citizen.dashboard'),
        };
    }
}