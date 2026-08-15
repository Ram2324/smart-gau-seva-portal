<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gaushala;
use App\Models\Veterinarian;
use App\Models\Volunteer;

class VerificationController extends Controller
{
    public function index()
    {
        $gaushalas = Gaushala::where('verified', false)->with('user')->get();
        $vets = Veterinarian::where('verified', false)->with('user')->get();
        $volunteers = Volunteer::where('verified', false)->with('user')->get();

        return view('admin.verifications.index', compact('gaushalas', 'vets', 'volunteers'));
    }

    public function verifyGaushala(Gaushala $gaushala)
    {
        $gaushala->update(['verified' => true]);
        return back()->with('success', 'Gaushala verify ho gayi!');
    }

    public function verifyVet(Veterinarian $veterinarian)
    {
        $veterinarian->update(['verified' => true]);
        return back()->with('success', 'Veterinarian verify ho gaya!');
    }

    public function verifyVolunteer(Volunteer $volunteer)
    {
        $volunteer->update(['verified' => true]);
        return back()->with('success', 'Volunteer verify ho gaya!');
    }
}