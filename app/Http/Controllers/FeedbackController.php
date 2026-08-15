<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function create()
    {
        return view('feedback.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'open';

        Feedback::create($validated);

        return back()->with('success', 'Feedback submit ho gayi! Dhanyawad.');
    }
}