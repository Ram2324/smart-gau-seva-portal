<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RescueRequest;

class RescueVerifyController extends Controller
{
    public function index()
    {
        $rescueRequests = RescueRequest::with(['reporter', 'volunteer.user', 'gaushala'])
            ->latest()
            ->get();

        return view('admin.rescue-verify.index', compact('rescueRequests'));
    }
}