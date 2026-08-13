<?php

namespace App\Http\Controllers\Gaushala;

use App\Http\Controllers\Controller;
use App\Models\RescueRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RescueRequestController extends Controller
{
    // Saari pending + apni accepted requests dikhao
    public function index()
    {
        $gaushala = Auth::user()->gaushala;

        $pendingRequests = RescueRequest::where('status', 'pending')
            ->latest()
            ->get();

        $myRequests = RescueRequest::where('assigned_gaushala_id', $gaushala->id)
            ->latest()
            ->get();

        return view('gaushala.rescue-requests.index', compact('pendingRequests', 'myRequests'));
    }

    // Single request details dekhne ke liye
    public function show(RescueRequest $rescueRequest)
    {
        return view('gaushala.rescue-requests.show', compact('rescueRequest'));
    }

    // Accept karne ke liye
    public function accept(RescueRequest $rescueRequest)
    {
        $gaushala = Auth::user()->gaushala;

        $rescueRequest->update([
            'status' => 'accepted',
            'assigned_gaushala_id' => $gaushala->id,
        ]);

        return back()->with('success', 'Rescue request accept kar li gayi!');
    }

    // Reject karne ke liye
    public function reject(RescueRequest $rescueRequest)
    {
        $rescueRequest->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Rescue request reject kar di gayi.');
    }

    // Status update karne ke liye (in_progress / completed)
    public function updateStatus(Request $request, RescueRequest $rescueRequest)
    {
        $request->validate([
            'status' => 'required|in:in_progress,completed',
        ]);

        $rescueRequest->update([
            'status' => $request->status,
            'resolved_at' => $request->status === 'completed' ? now() : null,
        ]);

        return back()->with('success', 'Status update ho gaya!');
    }
}