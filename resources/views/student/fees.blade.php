<x-layouts.student title="Fees">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            💳 My Fees
        </h1>

        <p class="text-gray-500 mt-1">
            Your fee payment status.
        </p>
    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Error Message --}}
    @if (session('error'))

        <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700">
            {{ session('error') }}
        </div>

    @endif


    {{-- Fee Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500">

            <p class="text-sm text-gray-500">
                Total Fees
            </p>

            <p class="text-2xl font-bold text-gray-800">
                Rs. {{ number_format($totalFees, 2) }}
            </p>

        </div>


        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-green-500">

            <p class="text-sm text-gray-500">
                Paid
            </p>

            <p class="text-2xl font-bold text-gray-800">
                Rs. {{ number_format($paidFees, 2) }}
            </p>

        </div>


        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-red-500">

            <p class="text-sm text-gray-500">
                Due
            </p>

            <p class="text-2xl font-bold text-gray-800">
                Rs. {{ number_format($dueFees, 2) }}
            </p>

        </div>

    </div>


    {{-- Fees Table --}}
    <div class="bg-white rounded-2xl shadow-md p-6">

        @if ($fees->isEmpty())

            <div class="text-center py-10">

                <div class="text-4xl mb-3">
                    📭
                </div>

                <p class="text-gray-500">
                    No fee records found.
                </p>

            </div>

        @else

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="border-b-2 border-gray-200">

                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase">
                                Fee Type
                            </th>

                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase">
                                Amount
                            </th>

                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase">
                                Due Date
                            </th>

                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase">
                                Payment Type
                            </th>

                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase">
                                Status
                            </th>

                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($fees as $fee)

                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">

                                <td class="py-3 px-3 text-sm font-medium text-gray-800">
                                    {{ $fee->fee_type }}
                                </td>


                                <td class="py-3 px-3 text-sm text-gray-600">
                                    Rs. {{ number_format($fee->amount, 2) }}
                                </td>


                                <td class="py-3 px-3 text-sm text-gray-500">
                                    {{ optional($fee->due_date)->format('d M Y') }}
                                </td>


                                <td class="py-3 px-3">

                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                        {{ $fee->payment_type === 'Khalti'
                                            ? 'bg-purple-100 text-purple-700'
                                            : 'bg-gray-100 text-gray-700' }}">

                                        {{ $fee->payment_type ?? 'Not Paid' }}

                                    </span>

                                </td>


                                <td class="py-3 px-3">

                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                        {{ $fee->paid_status === 'paid'
                                            ? 'bg-green-100 text-green-700'
                                            : ($fee->paid_status === 'partial'
                                                ? 'bg-yellow-100 text-yellow-700'
                                                : 'bg-red-100 text-red-700') }}">

                                        {{ ucfirst($fee->paid_status) }}

                                    </span>

                                </td>


                                <td class="py-3 px-3">

                                    @if ($fee->paid_status !== 'paid')

                                        <a href="{{ route('student.fees.pay', $fee->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-medium rounded-lg transition duration-200">

                                            Pay with Khalti

                                        </a>

                                    @else

                                        <span class="text-xs text-green-600 font-medium">
                                            Paid ✓
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            <div class="mt-6">
                {{ $fees->links() }}
            </div>

        @endif

    </div>

</x-layouts.student>
