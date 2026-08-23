<x-layouts.teacher title="Exam Subjects">

    {{-- Header --}}
    <div class="mb-8">

        <a href="{{ route('teacher.exams.index') }}"
           class="inline-flex items-center gap-1
                  text-sm text-blue-600
                  hover:text-blue-700
                  hover:underline">

            ← Back to Exams

        </a>


        <div class="flex flex-col sm:flex-row
                    sm:items-center sm:justify-between
                    gap-4 mt-5">

            <div>

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-xl
                                bg-purple-50
                                flex items-center justify-center
                                text-2xl">

                        📝

                    </div>


                    <div>

                        <h1 class="text-2xl md:text-3xl
                                   font-bold text-gray-800">

                            {{ $examData?->exam_name ?? 'Exam' }}

                        </h1>

                        <p class="text-gray-500 mt-1">

                            Subjects assigned for this examination.

                        </p>

                    </div>

                </div>

            </div>


            {{-- Subject Count --}}
            <div class="px-4 py-2 rounded-xl
                        bg-blue-50 text-blue-700
                        text-sm font-semibold">

                📚
                {{ $examSubjects->count() }}
                {{ $examSubjects->count() === 1 ? 'Subject' : 'Subjects' }}

            </div>

        </div>

    </div>


    {{-- Subjects Table --}}
    <div class="bg-white rounded-2xl shadow-md
                border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100">

            <h2 class="text-lg font-bold text-gray-800">
                Exam Subjects
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                View exam details and enter student results.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full">

                {{-- Table Header --}}
                <thead class="bg-gray-50">

                    <tr class="border-b border-gray-200">

                        <th class="text-left py-4 px-5
                                   text-xs font-semibold
                                   text-gray-500 uppercase
                                   tracking-wider">

                            Subject

                        </th>


                        <th class="text-left py-4 px-5
                                   text-xs font-semibold
                                   text-gray-500 uppercase
                                   tracking-wider">

                            Class / Section

                        </th>


                        <th class="text-left py-4 px-5
                                   text-xs font-semibold
                                   text-gray-500 uppercase
                                   tracking-wider">

                            Exam Date

                        </th>


                        <th class="text-left py-4 px-5
                                   text-xs font-semibold
                                   text-gray-500 uppercase
                                   tracking-wider">

                            Marks

                        </th>


                        <th class="text-left py-4 px-5
                                   text-xs font-semibold
                                   text-gray-500 uppercase
                                   tracking-wider">

                            Action

                        </th>

                    </tr>

                </thead>


                {{-- Table Body --}}
                <tbody>

                    @foreach ($examSubjects as $es)

                        @php

                            $canEnterResults =
                                $es->exam_date &&
                                now()->startOfDay()->gte($es->exam_date);

                        @endphp


                        <tr class="border-b border-gray-100
                                   hover:bg-gray-50 transition">


                            {{-- Subject --}}
                            <td class="py-4 px-5">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-xl
                                                bg-green-50
                                                flex items-center
                                                justify-center text-lg">

                                        📚

                                    </div>


                                    <div>

                                        <p class="text-sm font-bold
                                                  text-gray-800">

                                            {{ $es->subject?->subject_name ?? 'N/A' }}

                                        </p>


                                        @if ($es->subject?->code)

                                            <p class="text-xs text-gray-400 mt-0.5">

                                                {{ $es->subject->code }}

                                            </p>

                                        @endif

                                    </div>

                                </div>

                            </td>


                            {{-- Class / Section --}}
                            <td class="py-4 px-5">

                                <div>

                                    <p class="text-sm font-semibold
                                              text-gray-700">

                                        {{ $es->exam?->section?->schoolClass?->name ?? 'N/A' }}

                                    </p>


                                    <p class="text-xs text-gray-400 mt-0.5">

                                        Section
                                        {{ $es->exam?->section?->name ?? 'N/A' }}

                                    </p>

                                </div>

                            </td>


                            {{-- Exam Date --}}
                            <td class="py-4 px-5">

                                @if ($es->exam_date)

                                    @if ($canEnterResults)

                                        <span class="inline-flex
                                                     items-center gap-1.5
                                                     px-3 py-1.5
                                                     rounded-lg
                                                     bg-green-50
                                                     text-green-700
                                                     text-xs font-semibold">

                                            📅
                                            {{ $es->exam_date->format('d M Y') }}

                                        </span>

                                    @else

                                        <span class="inline-flex
                                                     items-center gap-1.5
                                                     px-3 py-1.5
                                                     rounded-lg
                                                     bg-orange-50
                                                     text-orange-700
                                                     text-xs font-semibold">

                                            🔒
                                            {{ $es->exam_date->format('d M Y') }}

                                        </span>

                                    @endif

                                @else

                                    <span class="inline-flex
                                                 items-center gap-1.5
                                                 px-3 py-1.5
                                                 rounded-lg
                                                 bg-gray-100
                                                 text-gray-500
                                                 text-xs font-semibold">

                                        📅 TBA

                                    </span>

                                @endif

                            </td>


                            {{-- Marks --}}
                            <td class="py-4 px-5">

                                <div class="flex flex-col sm:flex-row gap-1.5">

                                    <span class="px-2.5 py-1
                                                 rounded-md
                                                 bg-green-50
                                                 text-green-700
                                                 text-xs font-bold">

                                        Full: {{ $es->full_marks }}

                                    </span>


                                    <span class="px-2.5 py-1
                                                 rounded-md
                                                 bg-red-50
                                                 text-red-700
                                                 text-xs font-bold">

                                        Pass: {{ $es->pass_marks }}

                                    </span>

                                </div>

                            </td>


                            {{-- Action --}}
                            <td class="py-4 px-5">

                                @if ($canEnterResults)

                                    <a href="{{ route('teacher.results.index', [
                                        'exam_subject_id' => $es->id
                                    ]) }}"
                                       class="inline-flex items-center
                                              gap-2 px-4 py-2
                                              rounded-lg
                                              bg-blue-600
                                              text-white
                                              text-sm font-semibold
                                              hover:bg-blue-700
                                              transition
                                              shadow-sm">

                                        ✏️ Enter Results

                                    </a>

                                @else

                                    <div class="flex flex-col gap-1">

                                        <span class="inline-flex
                                                     items-center gap-2
                                                     px-4 py-2
                                                     rounded-lg
                                                     bg-gray-100
                                                     text-gray-400
                                                     text-sm
                                                     font-semibold
                                                     cursor-not-allowed">

                                            🔒 Not Available

                                        </span>


                                        @if ($es->exam_date)

                                            <span class="text-xs text-gray-400">

                                                Available on
                                                {{ $es->exam_date->format('d M Y') }}

                                            </span>

                                        @else

                                            <span class="text-xs text-gray-400">

                                                Exam date not set

                                            </span>

                                        @endif

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.teacher>
