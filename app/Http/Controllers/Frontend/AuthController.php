<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{

    public function showRegisterForm()
    {
        return view('auth.register');
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email',

            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],


            'gender' => ['required', 'in:male,female,other'],
            'dob' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:255'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_contact' => ['required', 'string', 'max:255'],

            'terms' => ['required', 'accepted'],
        ]);

        DB::transaction(function () use ($request, &$user) {

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
            ]);

            Student::create([
                'user_id' => $user->id,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'address' => $request->address,
                'guardian_name' => $request->guardian_name,
                'guardian_contact' => $request->guardian_contact,
            
            ]);
        });

        Auth::login($user);

        return redirect()->route('student.dashboard')
            ->with('success', 'Registration successful.');
    }


    public function showLoginForm()
    {
        return view('auth.login');
    }

//    login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        )) {

            return back()
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ])
                ->withInput();
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Admin frontend login not allowed
        if ($user->role === 'admin') {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Admin must login from the Admin Panel.',
                ]);
        }

        // Teacher Login
        if ($user->role === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }

        // Student Login
        if ($user->role === 'student') {
            return redirect()->route('student.dashboard');
        }

        // Unknown Role
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
// logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
