<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\RescueRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RescueTaskController extends Controller
{
    // Pending tasks (koi bhi accept kar sakta hai) + apni accepted tasks
    public function index()
    {
        $volunteer = Auth::user()->volunteer;

        $pendingTasks = RescueRequest::whereIn('status', ['pending'])
            ->latest()
            ->get();

        $myTasks = RescueRequest::where('assigned_volunteer_id', $volunteer->id)
            ->latest()
            ->get();

        return view('volunteer.rescue-tasks.index', compact('pendingTasks', 'myTasks'));
    }

    // Task accept karo
    public function accept(RescueRequest $rescueRequest)
    {
        $volunteer = Auth::user()->volunteer;

        $rescueRequest->update([
            'status' => 'accepted',
            'assigned_volunteer_id' => $volunteer->id,
        ]);

        $volunteer->update(['availability' => 'busy']);

        return back()->with('success', 'Rescue task accept kar liya!');
    }

    // Progress update karo (in_progress)
    public function markInProgress(RescueRequest $rescueRequest)
    {
        $rescueRequest->update(['status' => 'in_progress']);

        return back()->with('success', 'Task in-progress mark ho gaya.');
    }

    // Complete mark karo
    public function markCompleted(RescueRequest $rescueRequest)
    {
        $volunteer = Auth::user()->volunteer;

        $rescueRequest->update([
            'status' => 'completed',
            'resolved_at' => now(),
        ]);

        $volunteer->increment('total_rescues_completed');
        $volunteer->update(['availability' => 'available']);

        return back()->with('success', 'Rescue task complete ho gaya! 🎉');
    }
}