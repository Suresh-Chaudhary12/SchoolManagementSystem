<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\NewAdmissionRequestMail;
use App\Models\AdmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdmissionController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admission_requests,email|unique:users,email',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'address' => 'required|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_contact' => 'required|string|max:255',
        ]);

        try {
            // Create the admission request
            $admissionRequest = AdmissionRequest::create($validated);


                Mail::to('sureshchy796@gmail.com')->send(
                    new NewAdmissionRequestMail($admissionRequest)
                );
    

            return redirect()
                ->route('register')
                ->with('success', 'Your admission request has been submitted successfully! You will receive a confirmation email shortly.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again. Error: ' . $e->getMessage());
        }
    }
}
