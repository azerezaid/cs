<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'password' => ['nullable', Password::defaults(), 'confirmed'],
        ]);

        // Update name dan email
        auth()->user()->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update password jika ada
        if (!empty($validated['password'])) {
            auth()->user()->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()->route('profile.edit')->with('status', 'Profil berhasil diperbarui!');
    }
}
