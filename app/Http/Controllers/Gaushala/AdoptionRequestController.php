<?php

namespace App\Http\Controllers\Gaushala;

use App\Http\Controllers\Controller;
use App\Models\AdoptionRequest;
use Illuminate\Support\Facades\Auth;

class AdoptionRequestController extends Controller
{
    public function index()
    {
        $gaushala = Auth::user()->gaushala;

        $adoptions = AdoptionRequest::where('gaushala_id', $gaushala->id)
            ->with(['user', 'cow'])
            ->latest()
            ->get();

        return view('gaushala.adoptions.index', compact('adoptions'));
    }

    public function approve(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->update([
            'status' => 'approved',
            'start_date' => now(),
        ]);

        // Cow ko "adopted" mark karo
        $adoptionRequest->cow->update(['adopted' => true]);

        return back()->with('success', 'Adoption request approve ho gayi!');
    }

    public function reject(AdoptionRequest $adoptionRequest)
    {
        $adoptionRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Adoption request reject kar di gayi.');
    }
}