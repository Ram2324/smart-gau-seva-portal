<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Gaushala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    // Donate form dikhao (verified gaushalas ki list ke saath)
    public function create()
    {
        $gaushalas = Gaushala::where('verified', true)->get();

        return view('citizen.donate', compact('gaushalas'));
    }

    // Dummy payment process karo aur save karo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gaushala_id' => 'required|exists:gaushalas,id',
            'amount' => 'required|numeric|min:10',
            'purpose' => 'required|in:general,medical,food',
        ]);

        $validated['donor_id'] = Auth::id();
        $validated['transaction_id'] = 'TXN' . strtoupper(Str::random(10));
        $validated['payment_status'] = 'success'; // Dummy - hamesha success
        $validated['donated_at'] = now();

        Donation::create($validated);

        return redirect()->route('citizen.donate.history')
            ->with('success', 'Donation successful! Dhanyawad aapke yogdaan ke liye. 🙏');
    }

    // User ki apni donation history
    public function history()
    {
        $donations = Donation::where('donor_id', Auth::id())
            ->with('gaushala')
            ->latest()
            ->get();

        return view('citizen.donate-history', compact('donations'));
    }
}