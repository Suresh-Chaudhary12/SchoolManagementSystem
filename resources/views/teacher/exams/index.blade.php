<x-layouts.teacher title="Exams">

    {{-- Header --}}
    <div class="mb-8">

        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-xl bg-blue-50
                        flex items-center justify-center text-2xl">
                📅
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    My Exams
                </h1>

                <p class="text-gray-500 mt-1">
                    View your assigned examinations and subjects.
                </p>
            </div>

        </div>

    </div>


    {{-- Error --}}
    @if (session('error'))

        <div class="mb-6 rounded-xl border border-red-200
                    bg-red-50 p-4 text-red-700">

            <div class="flex items-center gap-2">
                <span>⚠️</span>
                <span class="text-sm font-medium">
                    {{ session('error') }}
                </span>
            </div>

        </div>

    @endif


    {{-- Success --}}
    @if (session('success'))

        <div class="mb-6 rounded-xl border border-green-200
                    bg-green-50 p-4 text-green-700">

            <div class="flex items-center gap-2">
                <span>✅</span>
                <span class="text-sm font-medium">
                    {{ session('success') }}
                </span>
            </div>

        </div>

    @endif


    @if ($exams->isEmpty())

        {{-- Empty State --}}
        <div class="bg-white rounded-2xl shadow-md
                    border border-gray-100 p-12 text-center">

            <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-50
                        flex items-center justify-center text-3xl mb-4">
                📭
            </div>

            <h3 class="text-lg font-semibold text-gray-800">
                No Exams Assigned
            </h3>

            <p class="text-gray-500 text-sm mt-1">
                You don't have any exams assigned to you yet.
            </p>

        </div>

    @else

        {{-- Summary --}}
        <div class="bg-white rounded-2xl shadow-sm
                    border border-gray-100 p-5 mb-6">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-gray-500">
                        My Examinations
                    </p>

                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        {{ $exams->count() }}
                    </p>

                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50
                            flex items-center justify-center text-2xl">
                    📝
                </div>

            </div>

        </div>


        {{-- Exam Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2
                    lg:grid-cols-3 gap-5 md:gap-6">

            @foreach ($exams as $examId => $subjects)

                @php

                    $exam = $subjects->first()->exam;

                    /*
                     * Get unique Class / Section combinations
                     */
                    $classSections = $subjects
                        ->map(function ($subject) {

                            return [
                                'class' => $subject->exam?->section?->schoolClass?->name,
                                'section' => $subject->exam?->section?->name,
                            ];

                        })
                        ->unique(function ($item) {

                            return ($item['class'] ?? '') . '-' .
                                   ($item['section'] ?? '');

                        })
                        ->values();


                    /*
                     * Get exam date range
                     */
                    $firstExamDate = $subjects
                        ->whereNotNull('exam_date')
                        ->sortBy('exam_date')
                        ->first()
                        ?->exam_date;

                    $lastExamDate = $subjects
                        ->whereNotNull('exam_date')
                        ->sortByDesc('exam_date')
                        ->first()
                        ?->exam_date;

                @endphp


                {{-- Exam Card --}}
                <div class="group bg-white rounded-2xl
                            shadow-sm hover:shadow-xl
                            transition-all duration-300
                            border border-gray-100
                            overflow-hidden">

                    <div class="p-6">


                        {{-- Top --}}
                        <div class="flex items-start justify-between gap-3">

                            <div class="w-12 h-12 rounded-xl bg-blue-50
                                        flex items-center justify-center
                                        text-2xl
                                        group-hover:scale-105
                                        transition">

                                📝

                            </div>


                            <span class="px-3 py-1.5 rounded-lg
                                         bg-green-50 text-green-700
                                         text-xs font-bold">

                                {{ $subjects->count() }}
                                {{ $subjects->count() === 1 ? 'Subject' : 'Subjects' }}

                            </span>

                        </div>


                        {{-- Exam Name --}}
                        <h2 class="text-xl font-bold text-gray-800 mt-5">

                            {{ $exam?->exam_name ?? 'Untitled Exam' }}

                        </h2>


                        {{-- Class / Section --}}
                        <div class="mt-4">

                            <p class="text-xs font-semibold
                                      text-gray-400 uppercase
                                      tracking-wider mb-2">

                                Class / Section

                            </p>


                            <div class="space-y-2">

                                @foreach ($classSections as $classSection)

                                    <div class="flex items-center gap-2">

                                        <span class="w-8 h-8 rounded-lg
                                                     bg-purple-50
                                                     flex items-center
                                                     justify-center">

                                            🏫

                                        </span>

                                        <div>

                                            <p class="text-sm font-semibold
                                                      text-gray-700">

                                                {{ $classSection['class'] ?? 'N/A' }}

                                            </p>

                                            <p class="text-xs text-gray-400">

                                                Section
                                                {{ $classSection['section'] ?? 'N/A' }}

                                            </p>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>


                        {{-- Date --}}
                        <div class="mt-4">

                            <p class="text-xs font-semibold
                                      text-gray-400 uppercase
                                      tracking-wider mb-2">

                                Exam Date

                            </p>


                            @if ($firstExamDate)

                                <span class="inline-flex items-center gap-2
                                             px-3 py-1.5 rounded-lg
                                             bg-blue-50 text-blue-700
                                             text-xs font-semibold">

                                    📅

                                    @if ($firstExamDate->eq($lastExamDate))

                                        {{ $firstExamDate->format('d M Y') }}

                                    @else

                                        {{ $firstExamDate->format('d M Y') }}
                                        —
                                        {{ $lastExamDate->format('d M Y') }}

                                    @endif

                                </span>

                            @else

                                <span class="inline-flex items-center gap-2
                                             px-3 py-1.5 rounded-lg
                                             bg-gray-100 text-gray-500
                                             text-xs font-semibold">

                                    📅 Date TBA

                                </span>

                            @endif

                        </div>


                        {{-- Subjects Preview --}}
                        <div class="mt-5">

                            <p class="text-xs font-semibold
                                      text-gray-400 uppercase
                                      tracking-wider mb-2">

                                Subjects

                            </p>


                            <div class="space-y-2">

                                @foreach ($subjects->take(3) as $subject)

                                    <div class="flex items-center gap-2
                                                text-sm text-gray-600">

                                        <span>
                                            📚
                                        </span>

                                        <span class="truncate">

                                            {{ $subject->subject?->subject_name ?? 'N/A' }}

                                        </span>

                                    </div>

                                @endforeach


                                @if ($subjects->count() > 3)

                                    <p class="text-xs text-gray-400">

                                        + {{ $subjects->count() - 3 }}
                                        more subjects

                                    </p>

                                @endif

                            </div>

                        </div>


                        {{-- View Subjects --}}
                        <a href="{{ route('teacher.exams.show', $examId) }}"
                           class="mt-6 w-full inline-flex
                                  items-center justify-center gap-2
                                  px-4 py-2.5 rounded-xl
                                  bg-blue-600 text-white
                                  text-sm font-semibold
                                  hover:bg-blue-700
                                  transition shadow-sm
                                  hover:shadow">

                            View Subjects

                            <span>→</span>

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</x-layouts.teacher>
