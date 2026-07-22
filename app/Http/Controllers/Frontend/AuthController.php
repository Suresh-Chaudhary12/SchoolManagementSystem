<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show Register Form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Student Registration
     */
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
                'status' => 'active',
            ]);
        });

        Auth::login($user);

        return redirect('/student')
            ->with('success', 'Registration successful.');
    }

    /**
     * Show Login Form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Login
     */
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

        return match ($user->role) {

            'admin' => redirect('/admin'),

            'teacher' => redirect('/teacher'),

            'student' => redirect('/student'),

            default => redirect('/login'),
        };
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
