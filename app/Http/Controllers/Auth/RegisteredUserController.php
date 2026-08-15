<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Gaushala;
use App\Models\Veterinarian;
use App\Models\Volunteer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:citizen,gaushala,vet,volunteer',

            // Gaushala fields
            'gaushala_name' => 'required_if:role,gaushala|nullable|string|max:255',
            'registration_no' => 'required_if:role,gaushala|nullable|string|unique:gaushalas,registration_no',
            'address' => 'required_if:role,gaushala|nullable|string',
            'city' => 'required_if:role,gaushala|nullable|string',
            'contact_number' => 'required_if:role,gaushala|nullable|string',
            'capacity' => 'nullable|integer|min:0',

            // Vet fields
            'qualification' => 'required_if:role,vet|nullable|string',
            'license_no' => 'required_if:role,vet|nullable|string|unique:veterinarians,license_no',
            'specialization' => 'nullable|string',
            'experience_years' => 'nullable|integer|min:0',

            // Volunteer fields
            'area_covered' => 'required_if:role,volunteer|nullable|string',
            'skills' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Role ke hisaab se related record banao (verified = false by default)
        if ($request->role === 'gaushala') {
            Gaushala::create([
                'user_id' => $user->id,
                'name' => $request->gaushala_name,
                'registration_no' => $request->registration_no,
                'address' => $request->address,
                'city' => $request->city,
                'contact_number' => $request->contact_number,
                'capacity' => $request->capacity ?? 0,
                'verified' => false,
            ]);
        } elseif ($request->role === 'vet') {
            Veterinarian::create([
                'user_id' => $user->id,
                'qualification' => $request->qualification,
                'license_no' => $request->license_no,
                'specialization' => $request->specialization,
                'experience_years' => $request->experience_years ?? 0,
                'verified' => false,
            ]);
        } elseif ($request->role === 'volunteer') {
            Volunteer::create([
                'user_id' => $user->id,
                'area_covered' => $request->area_covered,
                'skills' => $request->skills,
                'availability' => 'available',
                'verified' => false,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}