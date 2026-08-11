<x-layouts.student title="Attendance">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📊 My Attendance</h1>
        <p class="text-gray-500 mt-1">Your attendance history.</p>
    </div>

    @if (! $enrollment)
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-4xl mb-3">⏳</div>
            <p class="text-gray-500">You are not enrolled in a class yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-green-500">
                <p class="text-sm text-gray-500">Present</p>
                <p class="text-2xl font-bold text-gray-800">{{ $presentDays }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-red-500">
                <p class="text-sm text-gray-500">Absent</p>
                <p class="text-2xl font-bold text-gray-800">{{ $absentDays }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-yellow-500">
                <p class="text-sm text-gray-500">Late</p>
                <p class="text-2xl font-bold text-gray-800">{{ $lateDays }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            @if ($records->isEmpty())
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">📭</div>
                    <p class="text-gray-500">No attendance records yet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $record)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="py-3 px-3 text-sm text-gray-800">{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</td>
                                    <td class="py-3 px-3">
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                            {{ $record->status === 'present' ? 'bg-green-100 text-green-700' : ($record->status === 'late' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-sm text-gray-500">{{ $record->remarks ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    @endif

</x-layouts.student>
