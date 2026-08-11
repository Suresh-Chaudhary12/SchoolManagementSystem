<x-layouts.teacher title="Exams">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📅 My Exams</h1>
        <p class="text-gray-500 mt-1">Exams for the subjects you teach.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6">
        @if ($examSubjects->isEmpty())
            <div class="text-center py-10">
                <div class="text-4xl mb-3">🎉</div>
                <p class="text-gray-500">No exams assigned to you yet.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Exam</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Class / Section</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Dates</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Full / Pass Marks</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($examSubjects as $es)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <td class="py-3 px-3 text-sm font-medium text-gray-800">
                                    {{ $es->exam?->exam_name ?? 'Untitled' }}
                                </td>
                                <td class="py-3 px-3 text-sm text-gray-600">
                                    {{ $es->subject?->subject_name ?? 'N/A' }}
                                </td>
                                <td class="py-3 px-3 text-sm text-gray-600">
                                    {{ $es->exam?->section?->schoolClass?->name ?? 'N/A' }}
                                    {{ $es->exam?->section?->name ?? '' }}
                                </td>
                                <td class="py-3 px-3 text-sm text-gray-500">
                                    {{ optional($es->exam?->start_date)->format('d M Y') ?? 'TBA' }}
                                    &ndash;
                                    {{ optional($es->exam?->end_date)->format('d M Y') ?? 'TBA' }}
                                </td>
                                <td class="py-3 px-3 text-sm text-gray-600">
                                    {{ $es->full_marks }} / {{ $es->pass_marks }}
                                </td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('teacher.results.index', ['exam_subject_id' => $es->id]) }}"
                                        class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                                        Enter results →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-layouts.teacher>
