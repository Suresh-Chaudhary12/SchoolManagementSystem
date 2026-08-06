<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\NewAdmissionRequestMail;
use App\Models\AdmissionRequest;
use App\Models\School;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdmissionController extends Controller
{
    /**
     * Show the admission/registration form
     * Can accept school_id as query parameter
     */
    public function showForm(Request $request)
    {
        $schoolId = $request->query('school_id');
        $school = null;

        if ($schoolId) {
            $school = School::where('status', true)->find($schoolId);
        }

        return view('auth.register', compact('school'));
    }

    /**
     * Submit the admission/registration request
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'address' => 'required|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_contact' => 'required|string|max:255',
            'school_id' => 'required|exists:schools,id',
            'remarks' => 'nullable|string|max:1000',
        ]);

        // Check if email already exists for this school
        $existingRequest = AdmissionRequest::where('school_id', $validated['school_id'])
            ->where('email', $validated['email'])
            ->first();

        if ($existingRequest) {
            return back()
                ->withInput()
                ->with('error', 'An admission request with this email already exists for this school.');
        }

        try {
            // Add status to validated data
            $validated['status'] = 'pending';

            // Create the admission request
            $admissionRequest = AdmissionRequest::create($validated);
            $school = School::find($validated['school_id']);

            // Send email notification to admin
      if ($admissionRequest->school && $admissionRequest->school->email) {
    Mail::to($admissionRequest->school->email)->send(
        new NewAdmissionRequestMail($admissionRequest)
    );
}

            // Get school name for success message
            $schoolName = $admissionRequest->school ? $admissionRequest->school->name : '';

            return redirect()
                ->route('frontend.schools')
                ->with('success', 'Your admission request' . ($schoolName ? ' for ' . $schoolName : '') . ' has been submitted successfully! You will receive a confirmation email shortly.');

        } catch (Exception $e) {
            Log::error('Admission submission error: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again. Error: ' . $e->getMessage());
        }
    }
}
