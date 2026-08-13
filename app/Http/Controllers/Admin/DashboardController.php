<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cow;
use App\Models\RescueRequest;
use App\Models\Donation;
use App\Models\Gaushala;
use App\Models\Volunteer;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_cows' => Cow::count(),
            'total_rescues' => RescueRequest::count(),
            'pending_rescues' => RescueRequest::where('status', 'pending')->count(),
            'completed_rescues' => RescueRequest::where('status', 'completed')->count(),
            'total_donations' => Donation::where('payment_status', 'success')->sum('amount'),
            'active_volunteers' => Volunteer::where('availability', 'available')->count(),
            'registered_gaushalas' => Gaushala::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}