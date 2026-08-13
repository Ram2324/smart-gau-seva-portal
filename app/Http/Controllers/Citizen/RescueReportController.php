<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRescueRequest;
use App\Models\RescueRequest;
use Illuminate\Support\Facades\Auth;

class RescueReportController extends Controller
{
    // Form dikhane ke liye
    public function create()
    {
        return view('citizen.rescue-report.create');
    }

    // Form submit hone par save karne ke liye
    public function store(StoreRescueRequest $request)
    {
        $data = $request->validated();
        $data['reported_by'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('rescue-photos', 'public');
        }

        RescueRequest::create($data);

        return redirect()->route('citizen.rescue.my-reports')
            ->with('success', 'Rescue report submit ho gayi! Team jald hi contact karegi.');
    }

    // User ki apni saari reports dikhane ke liye
    public function myReports()
    {
        $reports = RescueRequest::where('reported_by', Auth::id())
            ->latest()
            ->get();

        return view('citizen.rescue-report.my-reports', compact('reports'));
    }
}