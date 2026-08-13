<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with(['donor', 'gaushala'])
            ->latest()
            ->get();

        $totalAmount = Donation::where('payment_status', 'success')->sum('amount');

        return view('admin.donations.index', compact('donations', 'totalAmount'));
    }
}