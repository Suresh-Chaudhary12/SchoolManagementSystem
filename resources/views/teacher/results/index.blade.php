<x-layouts.teacher title="Results">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            🏆 Manage Results
        </h1>
        <p class="text-gray-500 mt-1">
            Enter and update marks for the exams you teach.
        </p>
    </div>


    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
            <div class="flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif


    {{-- Error Message --}}
    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <div class="flex items-center gap-2">
                <span>⚠️</span>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif


    {{-- Exam / Subject Selector --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-6">

        <div class="flex items-center gap-3 mb-5">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center text-xl">
                📚
            </div>

            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Select Exam
                </h2>

                <p class="text-sm text-gray-500">
                    Choose an exam subject to manage results.
                </p>
            </div>
        </div>

        <form method="GET"
              action="{{ route('teacher.results.index') }}"
              class="flex flex-col sm:flex-row gap-3 sm:items-end">

            <div class="flex-1">

                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Exam & Subject
                </label>

                <select name="exam_subject_id"
                        onchange="this.form.submit()"
                        class="w-full rounded-xl border-gray-300
                               focus:border-blue-500 focus:ring-blue-500">

                    <option value="">
                        — Select an exam subject —
                    </option>

                    @foreach ($examSubjects as $es)

                        <option value="{{ $es->id }}"
                            @selected($selectedExamSubject?->id === $es->id)>

                            {{ $es->exam?->exam_name ?? 'Untitled Exam' }}
                            —
                            {{ $es->subject?->subject_name ?? 'N/A' }}

                            (
                                {{ $es->exam?->section?->schoolClass?->name ?? 'N/A' }}
                                {{ $es->exam?->section?->name ?? '' }}
                            )

                            —
                            {{ $es->exam_date?->format('d M Y') ?? 'Date TBA' }}

                        </option>

                    @endforeach

                </select>

            </div>

            <noscript>
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2.5 rounded-xl">
                    Go
                </button>
            </noscript>

        </form>

    </div>


    {{-- Selected Exam --}}
    @if ($selectedExamSubject)

        @php
            $examDate = $selectedExamSubject->exam_date;
            $canEnterResults = $examDate && now()->startOfDay()->gte($examDate);
        @endphp


        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

            {{-- Exam Header --}}
            <div class="p-6 border-b border-gray-100">

                <div class="flex flex-col lg:flex-row
                            lg:items-center lg:justify-between gap-5">

                    <div>

                        <div class="flex items-center gap-3">

                            <div class="w-12 h-12 rounded-xl bg-purple-50
                                        flex items-center justify-center text-2xl">
                                📝
                            </div>

                            <div>

                                <h3 class="text-xl font-bold text-gray-800">
                                    {{ $selectedExamSubject->subject?->subject_name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $selectedExamSubject->exam?->exam_name }}
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Exam Information --}}
                    <div class="flex flex-wrap gap-2">

                        {{-- Exam Date --}}
                        @if ($examDate)

                            @if ($canEnterResults)

                                <span class="inline-flex items-center gap-2
                                             px-3 py-2 rounded-lg
                                             bg-green-50 text-green-700
                                             text-xs font-semibold">
                                    📅
                                    Exam:
                                    {{ $examDate->format('d M Y') }}
                                </span>

                            @else

                                <span class="inline-flex items-center gap-2
                                             px-3 py-2 rounded-lg
                                             bg-orange-50 text-orange-700
                                             text-xs font-semibold">
                                    🔒
                                    Exam:
                                    {{ $examDate->format('d M Y') }}
                                </span>

                            @endif

                        @else

                            <span class="inline-flex items-center gap-2
                                         px-3 py-2 rounded-lg
                                         bg-gray-100 text-gray-500
                                         text-xs font-semibold">
                                📅 Date TBA
                            </span>

                        @endif


                        {{-- Full Marks --}}
                        <span class="inline-flex items-center gap-2
                                     px-3 py-2 rounded-lg
                                     bg-blue-50 text-blue-700
                                     text-xs font-semibold">
                            📊 Full: {{ $selectedExamSubject->full_marks }}
                        </span>


                        {{-- Pass Marks --}}
                        <span class="inline-flex items-center gap-2
                                     px-3 py-2 rounded-lg
                                     bg-red-50 text-red-700
                                     text-xs font-semibold">
                            🎯 Pass: {{ $selectedExamSubject->pass_marks }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- Result Entry Allowed --}}
            @if ($canEnterResults)

                @if ($students->isEmpty())

                    <div class="text-center py-14 px-6">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-50
                                    flex items-center justify-center text-3xl mb-4">
                            📭
                        </div>

                        <h3 class="text-lg font-semibold text-gray-800">
                            No Active Students
                        </h3>

                        <p class="text-gray-500 text-sm mt-1">
                            No active students are enrolled in this section.
                        </p>

                    </div>

                @else

                    {{-- Students Table --}}
                    <form method="POST"
                          action="{{ route('teacher.results.store', $selectedExamSubject) }}">

                        @csrf

                        <div class="overflow-x-auto">

                            <table class="w-full">

                                <thead class="bg-gray-50">

                                    <tr class="border-b border-gray-200">

                                        <th class="text-left py-4 px-5 text-xs
                                                   font-semibold text-gray-500
                                                   uppercase tracking-wider">
                                            Roll
                                        </th>

                                        <th class="text-left py-4 px-5 text-xs
                                                   font-semibold text-gray-500
                                                   uppercase tracking-wider">
                                            Student
                                        </th>

                                        <th class="text-left py-4 px-5 text-xs
                                                   font-semibold text-gray-500
                                                   uppercase tracking-wider">
                                            Marks
                                        </th>

                                        <th class="text-left py-4 px-5 text-xs
                                                   font-semibold text-gray-500
                                                   uppercase tracking-wider">
                                            Grade
                                        </th>

                                        <th class="text-left py-4 px-5 text-xs
                                                   font-semibold text-gray-500
                                                   uppercase tracking-wider">
                                            Remarks
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach ($students as $index => $row)

                                        <tr class="border-b border-gray-100
                                                   hover:bg-gray-50 transition">

                                            <input type="hidden"
                                                   name="results[{{ $index }}][student_id]"
                                                   value="{{ $row->enrollment->student_id }}">


                                            {{-- Roll --}}
                                            <td class="py-4 px-5">

                                                <span class="inline-flex items-center
                                                             justify-center min-w-9
                                                             px-2.5 py-1 rounded-lg
                                                             bg-gray-100 text-gray-700
                                                             text-xs font-bold">

                                                    {{ $row->enrollment->roll_no }}

                                                </span>

                                            </td>


                                            {{-- Student --}}
                                            <td class="py-4 px-5">

                                                <div class="flex items-center gap-3">

                                                    <div class="w-9 h-9 rounded-full
                                                                bg-blue-50
                                                                flex items-center
                                                                justify-center">
                                                        👨‍🎓
                                                    </div>

                                                    <span class="text-sm font-semibold
                                                                 text-gray-800">

                                                        {{ $row->enrollment->student?->user?->name ?? 'N/A' }}

                                                    </span>

                                                </div>

                                            </td>


                                            {{-- Marks --}}
                                            <td class="py-4 px-5">

                                                <input type="number"
                                                       step="0.01"
                                                       min="0"
                                                       max="{{ $selectedExamSubject->full_marks }}"
                                                       name="results[{{ $index }}][mark_obtained]"
                                                       value="{{ old("results.$index.mark_obtained", $row->result?->mark_obtained) }}"
                                                       placeholder="0–{{ $selectedExamSubject->full_marks }}"
                                                       class="w-28 rounded-lg
                                                              border-gray-300
                                                              focus:border-blue-500
                                                              focus:ring-blue-500
                                                              text-sm">

                                            </td>


                                            {{-- Grade --}}
                                            <td class="py-4 px-5">

                                                <input type="text"
                                                       maxlength="5"
                                                       name="results[{{ $index }}][grade]"
                                                       value="{{ old("results.$index.grade", $row->result?->grade) }}"
                                                       placeholder="A+"
                                                       class="w-20 rounded-lg
                                                              border-gray-300
                                                              focus:border-blue-500
                                                              focus:ring-blue-500
                                                              text-sm uppercase">

                                            </td>


                                            {{-- Remarks --}}
                                            <td class="py-4 px-5">

                                                <input type="text"
                                                       maxlength="255"
                                                       name="results[{{ $index }}][remarks]"
                                                       value="{{ old("results.$index.remarks", $row->result?->remarks) }}"
                                                       placeholder="Optional"
                                                       class="w-full rounded-lg
                                                              border-gray-300
                                                              focus:border-blue-500
                                                              focus:ring-blue-500
                                                              text-sm">

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        @error('results')
                            <p class="text-sm text-red-600 mt-3 px-6">
                                {{ $message }}
                            </p>
                        @enderror


                        {{-- Save Button --}}
                        <div class="flex justify-end p-6 border-t border-gray-100">

                            <button type="submit"
                                    class="inline-flex items-center gap-2
                                           bg-blue-600 hover:bg-blue-700
                                           text-white font-semibold
                                           px-6 py-2.5 rounded-xl
                                           transition shadow-sm hover:shadow">

                                💾 Save Results

                            </button>

                        </div>

                    </form>

                @endif


            {{-- Result Entry Locked --}}
            @else

                <div class="text-center py-16 px-6">

                    <div class="w-20 h-20 mx-auto rounded-2xl
                                bg-orange-50
                                flex items-center justify-center
                                text-4xl mb-5">
                        🔒
                    </div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Result Entry Locked
                    </h3>

                    @if ($examDate)

                        <p class="text-gray-500 mt-2 max-w-md mx-auto">
                            Results can only be entered on or after the
                            exam date.
                        </p>

                        <div class="mt-5 inline-flex items-center gap-2
                                    px-4 py-2.5 rounded-xl
                                    bg-orange-50 text-orange-700
                                    font-semibold text-sm">

                            📅 Exam Date:
                            {{ $examDate->format('d M Y') }}

                        </div>

                        <p class="text-xs text-gray-400 mt-3">
                            Please return after the exam date to enter marks.
                        </p>

                    @else

                        <p class="text-gray-500 mt-2">
                            Exam date has not been set yet.
                        </p>

                    @endif

                </div>

            @endif

        </div>

    @else

        {{-- No Exam Selected --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100
                    p-12 text-center">

            <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-50
                        flex items-center justify-center text-3xl mb-4">
                📝
            </div>

            <h3 class="text-lg font-semibold text-gray-800">
                Select an Exam & Subject
            </h3>

            <p class="text-gray-500 text-sm mt-1">
                Choose an exam subject above to view and manage student results.
            </p>

        </div>

    @endif

</x-layouts.teacher>
