<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // This method simply returns the view that contains our form.
        return view('users.create');
    }

    /**
     * Store a newly created user in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming request data.
        // The rules should match your form inputs and database constraints.
        $validatedData = $request->validate([
            'nis'      => ['required', 'string', 'max:20', Rule::unique('users', 'nis')],
            'nama'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'no_telp'  => ['required', 'string', 'max:20'],
            'pass'     => ['required', 'string', 'min:8'], // You might want a confirmation field in a real app
            'foto'     => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:10240'], // Handle photo upload (optional for now)
        ]);

        // 2. Handle the file upload (if a photo was provided)
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            // Store the file in 'public/profile_photos' and get its path.
            $fotoPath = $request->file('foto')->store('profile_photos', 'public');
        }

        // 3. Create and save the new user.
        User::create([
            'nis' => $validatedData['nis'],
            'nama' => $validatedData['nama'],
            'email' => $validatedData['email'],
            'no_telp' => $validatedData['no_telp'],
            'pass' => Hash::make($validatedData['pass']), // Always hash passwords!
            'foto' => $fotoPath, // Save the path to the photo
        ]);

        // 4. Redirect back to a success page with a success message.
        // We will redirect to the dashboard for now.
        return redirect()->route('dashboard')->with('success', 'User created successfully!');
    }
}
