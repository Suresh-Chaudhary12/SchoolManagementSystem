<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function initiate($id)
{
    $fee = Fee::findOrFail($id);

    $user = Auth::user();
    $student = $user->student;

    // Student check
    if (!$student) {
        abort(404, 'Student not found.');
    }

    // Make sure this fee belongs to logged-in student
    if ($fee->student_id != $student->id) {
        abort(403);
    }

    // Already paid
    if ($fee->paid_status === 'paid') {
        return redirect()
            ->route('student.fees')
            ->with('error', 'This fee is already paid.');
    }

    // Khalti amount is in paisa
    $amount = (int) ($fee->amount * 100);

    $response = Http::withHeaders([
        'Authorization' => 'Key ' . env('KHALTI_SECRET_KEY'),
        'Content-Type' => 'application/json',
    ])->post(
        env('KHALTI_BASEURL') . 'epayment/initiate/',
        [
            'return_url' => url('/student/fees'),

            'website_url' => url('/'),

            'amount' => $amount,

            'purchase_order_id' => 'FEE-' . $fee->id,

            'purchase_order_name' => $fee->fee_type,

            'customer_info' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]
    );

    // Debug Khalti response
    if (!$response->successful()) {
        dd([
            'base_url' => env('KHALTI_BASEURL'),
            'amount' => $amount,
            'status' => $response->status(),
            'response' => $response->json(),
            'raw_response' => $response->body(),
        ]);
    }

    $data = $response->json();

    if (isset($data['payment_url'])) {
        return redirect($data['payment_url']);
    }

    dd([
        'message' => 'Khalti payment URL not returned.',
        'response' => $data,
    ]);
}
}
