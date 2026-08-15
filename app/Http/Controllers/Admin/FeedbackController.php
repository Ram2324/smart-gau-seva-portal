<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with('user')->latest()->get();

        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function markResolved(Feedback $feedback)
    {
        $feedback->update(['status' => 'resolved']);

        return back()->with('success', 'Feedback resolved mark ho gayi.');
    }
}