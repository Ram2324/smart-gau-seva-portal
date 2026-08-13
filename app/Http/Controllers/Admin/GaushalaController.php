<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gaushala;
use Illuminate\Http\Request;

class GaushalaController extends Controller
{
    public function index()
    {
        $gaushalas = Gaushala::with('user')->latest()->get();

        return view('admin.gaushalas.index', compact('gaushalas'));
    }

    public function toggleVerify(Gaushala $gaushala)
    {
        $gaushala->update([
            'verified' => !$gaushala->verified,
        ]);

        return back()->with('success', 'Gaushala verification status update ho gaya.');
    }

    public function destroy(Gaushala $gaushala)
    {
        $gaushala->delete();

        return back()->with('success', 'Gaushala record delete ho gaya.');
    }
}