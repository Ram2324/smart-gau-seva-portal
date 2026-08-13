<?php

namespace App\Http\Controllers\Gaushala;

use App\Http\Controllers\Controller;
use App\Models\Cow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CowController extends Controller
{
    // Saari cows list karo
    public function index()
    {
        $gaushala = Auth::user()->gaushala;

        $cows = Cow::where('gaushala_id', $gaushala->id)
            ->latest()
            ->get();

        return view('gaushala.cows.index', compact('cows'));
    }

    // Add karne ka form dikhao
    public function create()
    {
        return view('gaushala.cows.create');
    }

    // Naya cow save karo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tag_number' => 'required|string|unique:cows,tag_number',
            'name' => 'nullable|string|max:100',
            'breed' => 'nullable|string|max:100',
            'age' => 'nullable|integer|min:0',
            'gender' => 'required|in:male,female',
            'health_status' => 'required|in:healthy,sick,critical,recovering',
            'photo' => 'nullable|image|max:2048',
        ]);

        $validated['gaushala_id'] = Auth::user()->gaushala->id;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('cow-photos', 'public');
        }

        Cow::create($validated);

        return redirect()->route('gaushala.cows.index')->with('success', 'Cow add ho gayi!');
    }

    // Edit form dikhao
    public function edit(Cow $cow)
    {
        return view('gaushala.cows.edit', compact('cow'));
    }

    // Update karo
    public function update(Request $request, Cow $cow)
    {
        $validated = $request->validate([
            'tag_number' => 'required|string|unique:cows,tag_number,' . $cow->id,
            'name' => 'nullable|string|max:100',
            'breed' => 'nullable|string|max:100',
            'age' => 'nullable|integer|min:0',
            'gender' => 'required|in:male,female',
            'health_status' => 'required|in:healthy,sick,critical,recovering',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($cow->photo) {
                Storage::disk('public')->delete($cow->photo);
            }
            $validated['photo'] = $request->file('photo')->store('cow-photos', 'public');
        }

        $cow->update($validated);

        return redirect()->route('gaushala.cows.index')->with('success', 'Cow details update ho gayi!');
    }

    // Delete karo
    public function destroy(Cow $cow)
    {
        if ($cow->photo) {
            Storage::disk('public')->delete($cow->photo);
        }

        $cow->delete();

        return back()->with('success', 'Cow record delete ho gaya.');
    }
}