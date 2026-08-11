<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        return view('teacher.profile.edit', compact('user', 'teacher'));
    }

    /**
     * Update name, email, photo, and the editable teacher fields.
     * Salary, joining date, and status are admin-controlled and left out on purpose.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        abort_unless($teacher, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:20'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'profile_photo' => $validated['profile_photo'] ?? $user->profile_photo,
        ]);

        $teacher->update([
            'phone' => $validated['phone'] ?? null,
            'qualification' => $validated['qualification'] ?? null,
            'address' => $validated['address'],
        ]);

        return redirect()
            ->route('teacher.profile.edit')
            ->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('teacher.profile.edit')
            ->with('success', 'Password changed successfully.');
    }
}
