<?php

namespace App\Http\Controllers\Vet;

use App\Http\Controllers\Controller;
use App\Models\Cow;
use Illuminate\Support\Facades\Auth;

class AssignedCowController extends Controller
{
    public function index()
    {
        $vet = Auth::user()->veterinarian;

        $cows = Cow::where('gaushala_id', $vet->assigned_gaushala_id)
            ->latest()
            ->get();

        return view('vet.assigned-cows', compact('cows'));
    }
}