<x-layouts.student title="Results">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">🏆 My Results</h1>
        <p class="text-gray-500 mt-1">Your exam results.</p>
    </div>

    @if ($results->isEmpty())
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-4xl mb-3">📭</div>
            <p class="text-gray-500">No results published yet.</p>
        </div>
    @else
        @foreach ($results as $examName => $rows)
            <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ $examName }}</h3>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Marks Obtained</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Full Marks</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Grade</th>
                                <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $result)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="py-3 px-3 text-sm font-medium text-gray-800">
                                        {{ $result->examSubject?->subject?->subject_name ?? 'N/A' }}
                                    </td>
                                    <td class="py-3 px-3 text-sm text-gray-600">{{ $result->mark_obtained }}</td>
                                    <td class="py-3 px-3 text-sm text-gray-600">{{ $result->examSubject?->full_marks ?? 'N/A' }}</td>
                                    <td class="py-3 px-3 text-sm text-gray-600">{{ $result->grade ?? '—' }}</td>
                                    <td class="py-3 px-3 text-sm text-gray-500">{{ $result->remarks ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @endif

</x-layouts.student>
