<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Initiate Khalti Payment
     */
    public function initiate($id)
    {
        $user = Auth::user();
        $student = $user->student;

        // Student check
        if (!$student) {
            abort(404, 'Student not found.');
        }

        // Find fee
        $fee = Fee::findOrFail($id);

        // Make sure this fee belongs to logged-in student
        if ($fee->student_id != $student->id) {
            abort(403, 'Unauthorized access to this fee.');
        }

        // Already paid
        if ($fee->paid_status === 'paid') {
            return redirect()
                ->route('student.fees')
                ->with('error', 'This fee is already paid.');
        }

        // Amount must be in paisa
        $amount = (int) round($fee->amount * 100);



        // Khalti Initiate API
        $response = Http::withHeaders([
            'Authorization' => 'Key ' . env('KHALTI_SECRET_KEY'),
            'Content-Type' => 'application/json',
        ])->post(
            rtrim(env('KHALTI_BASEURL'), '/') . '/epayment/initiate/',
            [
                'return_url' => route('student.khalti.callback'),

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

        // Log response for debugging
        Log::info('Khalti Initiate Response', [
            'status' => $response->status(),
            'response' => $response->json(),
        ]);

        // Khalti API error
        if (!$response->successful()) {
            return redirect()
                ->route('student.fees')
                ->with(
                    'error',
                    'Khalti payment initiation failed. ' . $response->body()
                );
        }

        $data = $response->json();

        // Redirect to Khalti
        if (!empty($data['payment_url'])) {
            return redirect()->away($data['payment_url']);
        }

        return redirect()
            ->route('student.fees')
            ->with('error', 'Khalti payment URL was not returned.');
    }


    /**
     * Khalti Callback
     *
     * Khalti redirects the user here after payment attempt.
     * We verify the transaction using Khalti Lookup API.
     */
    public function callback(Request $request)
    {
        // Get Khalti response values
        $pidx = $request->query('pidx');
        $status = $request->query('status');
        $purchaseOrderId = $request->query('purchase_order_id');

        Log::info('Khalti Callback Received', [
            'pidx' => $pidx,
            'status' => $status,
            'purchase_order_id' => $purchaseOrderId,
            'all_data' => $request->all(),
        ]);

        // Required data check
        if (!$pidx || !$purchaseOrderId) {
            return redirect()
                ->route('student.fees')
                ->with(
                    'error',
                    'Invalid Khalti payment response.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Extract Fee ID
        |--------------------------------------------------------------------------
        |
        | Example:
        | FEE-10
        |
        | becomes:
        | 10
        |
        */

        if (!str_starts_with($purchaseOrderId, 'FEE-')) {
            return redirect()
                ->route('student.fees')
                ->with(
                    'error',
                    'Invalid purchase order.'
                );
        }

        $feeId = str_replace('FEE-', '', $purchaseOrderId);

        // Logged-in student
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            abort(404, 'Student not found.');
        }

        /*
        |--------------------------------------------------------------------------
        | Find Fee
        |--------------------------------------------------------------------------
        |
        | Security:
        | The fee must belong to the logged-in student.
        |
        */

        $fee = Fee::where('id', $feeId)
            ->where('student_id', $student->id)
            ->first();

        if (!$fee) {
            abort(403, 'Unauthorized payment.');
        }

        // Already paid
        if ($fee->paid_status === 'paid') {
            return redirect()
                ->route('student.fees')
                ->with(
                    'success',
                    'This fee has already been paid.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Payment With Khalti Lookup API
        |--------------------------------------------------------------------------
        */

        $response = Http::withHeaders([
            'Authorization' => 'Key ' . env('KHALTI_SECRET_KEY'),
            'Content-Type' => 'application/json',
        ])->post(
            rtrim(env('KHALTI_BASEURL'), '/') . '/epayment/lookup/',
            [
                'pidx' => $pidx,
            ]
        );

        // Log lookup response
        Log::info('Khalti Lookup Response', [
            'status' => $response->status(),
            'response' => $response->json(),
        ]);

        // Lookup API failed
        if (!$response->successful()) {
            return redirect()
                ->route('student.fees')
                ->with(
                    'error',
                    'Unable to verify Khalti payment.'
                );
        }

        $data = $response->json();

        /*
        |--------------------------------------------------------------------------
        | Check Payment Status
        |--------------------------------------------------------------------------
        */

        if (($data['status'] ?? null) !== 'Completed') {

            return redirect()
                ->route('student.fees')
                ->with(
                    'error',
                    'Payment was not completed. Status: ' .
                    ($data['status'] ?? $status ?? 'Unknown')
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Amount
        |--------------------------------------------------------------------------
        */

        $expectedAmount = (int) round($fee->amount * 100);

        $paidAmount = (int) ($data['total_amount'] ?? 0);

        if ($paidAmount !== $expectedAmount) {

            Log::warning('Khalti Amount Mismatch', [
                'fee_id' => $fee->id,
                'expected_amount' => $expectedAmount,
                'paid_amount' => $paidAmount,
                'pidx' => $pidx,
            ]);

            return redirect()
                ->route('student.fees')
                ->with(
                    'error',
                    'Payment amount verification failed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Successful
        |--------------------------------------------------------------------------
        */

        $fee->update([
    'paid_status' => 'paid',
    'payment_type' => 'Khalti',
]);

        Log::info('Khalti Payment Completed', [
            'fee_id' => $fee->id,
            'student_id' => $student->id,
            'pidx' => $pidx,
            'amount' => $paidAmount,
        ]);

        return redirect()
            ->route('student.fees')
            ->with(
                'success',
                'Payment completed successfully!'
            );
    }
}
