<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\AdoptionRequest;
use App\Models\Cow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionController extends Controller
{
    // Adopt ke liye available cows dikhao (jo already adopted nahi hain)
    public function browse()
    {
        $cows = Cow::where('adopted', false)
            ->with('gaushala')
            ->latest()
            ->get();

        return view('citizen.adoption.browse-cows', compact('cows'));
    }

    // Adoption request submit karo
    public function store(Request $request, Cow $cow)
    {
        $validated = $request->validate([
            'monthly_amount' => 'required|numeric|min:100',
        ]);

        AdoptionRequest::create([
            'user_id' => Auth::id(),
            'cow_id' => $cow->id,
            'gaushala_id' => $cow->gaushala_id,
            'monthly_amount' => $validated['monthly_amount'],
            'status' => 'pending',
        ]);

        return redirect()->route('citizen.adoption.my-adoptions')
            ->with('success', 'Adoption request submit ho gayi! Gaushala approve karegi jald.');
    }

    // User ki apni adoption requests
    public function myAdoptions()
    {
        $adoptions = AdoptionRequest::where('user_id', Auth::id())
            ->with(['cow', 'gaushala'])
            ->latest()
            ->get();

        return view('citizen.adoption.my-adoptions', compact('adoptions'));
    }
}