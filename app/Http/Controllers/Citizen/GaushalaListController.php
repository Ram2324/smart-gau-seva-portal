<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\Gaushala;

class GaushalaListController extends Controller
{
    public function index()
    {
        $gaushalas = Gaushala::where('verified', true)->get();

        return view('citizen.nearby-gaushalas', compact('gaushalas'));
    }
}