<x-layouts.teacher title="Results">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">🏆 Manage Results</h1>
        <p class="text-gray-500 mt-1">Enter and update marks for the exams you teach.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Exam / Subject Selector -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('teacher.results.index') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-600 mb-1">Exam & Subject</label>
                <select name="exam_subject_id" onchange="this.form.submit()"
                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">— Select an exam subject —</option>
                    @foreach ($examSubjects as $es)
                        <option value="{{ $es->id }}" @selected($selectedExamSubject?->id === $es->id)>
                            {{ $es->exam?->exam_name ?? 'Untitled Exam' }} —
                            {{ $es->subject?->subject_name ?? 'N/A' }}
                            ({{ $es->exam?->section?->schoolClass?->name ?? 'N/A' }} {{ $es->exam?->section?->name ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <noscript>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-xl">Go</button>
            </noscript>
        </form>
    </div>

    @if ($selectedExamSubject)
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-wrap justify-between items-center mb-6 gap-2">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $selectedExamSubject->subject?->subject_name }} —
                        {{ $selectedExamSubject->exam?->exam_name }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        Full marks: {{ $selectedExamSubject->full_marks }} ·
                        Pass marks: {{ $selectedExamSubject->pass_marks }}
                    </p>
                </div>
            </div>

            @if ($students->isEmpty())
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">📭</div>
                    <p class="text-gray-500">No active students enrolled in this section.</p>
                </div>
            @else
                <form method="POST" action="{{ route('teacher.results.store', $selectedExamSubject) }}">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Roll</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Marks</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Grade</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $index => $row)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <input type="hidden" name="results[{{ $index }}][student_id]" value="{{ $row->enrollment->student_id }}">
                                        <td class="py-3 px-3 text-sm text-gray-600">{{ $row->enrollment->roll_no }}</td>
                                        <td class="py-3 px-3 text-sm text-gray-800 font-medium">
                                            {{ $row->enrollment->student?->user?->name ?? 'N/A' }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="number" step="0.01" min="0"
                                                max="{{ $selectedExamSubject->full_marks }}"
                                                name="results[{{ $index }}][mark_obtained]"
                                                value="{{ old("results.$index.mark_obtained", $row->result?->mark_obtained) }}"
                                                class="w-24 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" maxlength="5"
                                                name="results[{{ $index }}][grade]"
                                                value="{{ old("results.$index.grade", $row->result?->grade) }}"
                                                class="w-20 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </td>
                                        <td class="py-3 px-3">
                                            <input type="text" maxlength="255"
                                                name="results[{{ $index }}][remarks]"
                                                value="{{ old("results.$index.remarks", $row->result?->remarks) }}"
                                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @error('results')
                        <p class="text-sm text-red-600 mt-3">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end mt-6">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-xl transition">
                            Save Results
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-4xl mb-3">📝</div>
            <p class="text-gray-500">Select an exam & subject above to enter marks.</p>
        </div>
    @endif

</x-layouts.teacher>
