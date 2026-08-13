<?php

namespace App\Http\Controllers\Vet;

use App\Http\Controllers\Controller;
use App\Models\Cow;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    // Ek cow ke saare records + add form dikhao
    public function index(Cow $cow)
    {
        $records = MedicalRecord::where('cow_id', $cow->id)
            ->latest('record_date')
            ->get();

        return view('vet.medical-records.index', compact('cow', 'records'));
    }

    // Naya record save karo
    public function store(Request $request, Cow $cow)
    {
        $validated = $request->validate([
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'medicines_given' => 'nullable|string',
            'vaccination_name' => 'nullable|string',
            'next_vaccination_date' => 'nullable|date',
            'record_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $validated['cow_id'] = $cow->id;
        $validated['vet_id'] = Auth::user()->veterinarian->id;

        MedicalRecord::create($validated);

        // Agar record add hote waqt health status bhi update karna ho to yahan kar sakte hain
        return back()->with('success', 'Medical record add ho gaya!');
    }
}