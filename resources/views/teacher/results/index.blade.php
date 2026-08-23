<x-layouts.teacher title="Results">

    {{-- ========================================================= --}}
    {{-- PAGE HEADER --}}
    {{-- ========================================================= --}}

    <div class="mb-8">

        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            🏆 Manage Results
        </h1>

        <p class="text-gray-500 mt-1">
            Select an exam, choose a subject, and enter student results.
        </p>

    </div>


    {{-- ========================================================= --}}
    {{-- SUCCESS MESSAGE --}}
    {{-- ========================================================= --}}

    @if (session('success'))

        <div class="mb-6 rounded-xl border border-green-200
                    bg-green-50 p-4 text-green-700">

            <div class="flex items-center gap-2">

                <span>✅</span>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- ERROR MESSAGE --}}
    {{-- ========================================================= --}}

    @if (session('error'))

        <div class="mb-6 rounded-xl border border-red-200
                    bg-red-50 p-4 text-red-700">

            <div class="flex items-center gap-2">

                <span>⚠️</span>

                <span>
                    {{ session('error') }}
                </span>

            </div>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- VALIDATION ERRORS --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

        <div class="mb-6 rounded-xl border border-red-200
                    bg-red-50 p-4 text-red-700">

            <div class="font-semibold mb-2">
                Please fix the following errors:
            </div>

            <ul class="list-disc list-inside text-sm">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- EXAM AND SUBJECT SELECTOR --}}
    {{-- ========================================================= --}}

    <div class="bg-white rounded-2xl shadow-md
                border border-gray-100 p-6 mb-6">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-11 h-11 rounded-xl bg-blue-50
                        flex items-center justify-center text-xl">

                📝

            </div>

            <div>

                <h2 class="text-lg font-bold text-gray-800">
                    Select Exam & Subject
                </h2>

                <p class="text-sm text-gray-500">

                    First select an exam, then choose a subject.

                </p>

            </div>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


            {{-- ========================================================= --}}
            {{-- STEP 1: SELECT EXAM --}}
            {{-- ========================================================= --}}

            <form
                method="GET"
                action="{{ route('teacher.results.index') }}"
            >

                <label
                    class="block text-sm font-semibold
                           text-gray-700 mb-2"
                >

                    1. Select Exam

                </label>


                <select
                    name="exam_id"
                    onchange="this.form.submit()"

                    class="w-full rounded-xl border-gray-300
                           focus:border-blue-500
                           focus:ring-blue-500"
                >

                    <option value="">
                        — Select Exam —
                    </option>


                    @foreach ($exams as $exam)

                        <option
                            value="{{ $exam->id }}"

                            @selected(
                                $selectedExam?->id == $exam->id
                            )
                        >

                            {{ $exam->exam_name ?? 'Untitled Exam' }}

                        </option>

                    @endforeach

                </select>

            </form>


            {{-- ========================================================= --}}
            {{-- STEP 2: SELECT SUBJECT --}}
            {{-- ========================================================= --}}

            <form
                method="GET"
                action="{{ route('teacher.results.index') }}"
            >

                {{-- Keep selected exam --}}
                @if ($selectedExam)

                    <input
                        type="hidden"
                        name="exam_id"
                        value="{{ $selectedExam->id }}"
                    >

                @endif


                <label
                    class="block text-sm font-semibold
                           text-gray-700 mb-2"
                >

                    2. Select Subject

                </label>


                <select
                    name="exam_subject_id"

                    onchange="this.form.submit()"

                    @disabled(!$selectedExam)

                    class="w-full rounded-xl border-gray-300
                           focus:border-blue-500
                           focus:ring-blue-500
                           disabled:bg-gray-100
                           disabled:text-gray-400"
                >

                    @if (!$selectedExam)

                        <option value="">
                            — Select Exam First —
                        </option>

                    @else

                        <option value="">
                            — Select Subject —
                        </option>


                        @foreach ($examSubjects as $examSubject)

                            <option
                                value="{{ $examSubject->id }}"

                                @selected(
                                    $selectedExamSubject?->id
                                    == $examSubject->id
                                )
                            >

                                {{ $examSubject->subject?->subject_name ?? 'N/A' }}

                                @if ($examSubject->exam_date)

                                    — {{ $examSubject->exam_date->format('d M Y') }}

                                @endif

                            </option>

                        @endforeach

                    @endif

                </select>

            </form>

        </div>


        {{-- Selected exam information --}}

        @if ($selectedExam)

            <div class="mt-5 p-4 rounded-xl
                        bg-blue-50 border border-blue-100">

                <div class="flex items-center gap-2
                            text-sm text-blue-700">

                    <span>📚</span>

                    <span class="font-semibold">

                        Selected Exam:

                        {{ $selectedExam->exam_name }}

                    </span>

                </div>

            </div>

        @endif

    </div>


    {{-- ========================================================= --}}
    {{-- SELECTED SUBJECT --}}
    {{-- ========================================================= --}}

    @if ($selectedExamSubject)

        @php

            $examDate =
                $selectedExamSubject->exam_date;

            $canEnterResults =
                $examDate &&
                now()->startOfDay()
                    ->gte(
                        $examDate->copy()->startOfDay()
                    );

        @endphp


        <div
            class="bg-white rounded-2xl shadow-md
                   border border-gray-100 overflow-hidden"
        >


            {{-- ========================================================= --}}
            {{-- EXAM HEADER --}}
            {{-- ========================================================= --}}

            <div class="p-6 border-b border-gray-100">

                <div
                    class="flex flex-col lg:flex-row
                           lg:items-center lg:justify-between gap-5"
                >


                    {{-- Subject information --}}

                    <div>

                        <div class="flex items-center gap-3">

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-purple-50 flex
                                       items-center justify-center
                                       text-2xl"
                            >

                                📖

                            </div>


                            <div>

                                <h3
                                    class="text-xl font-bold
                                           text-gray-800"
                                >

                                    {{ $selectedExamSubject->subject?->subject_name ?? 'N/A' }}

                                </h3>


                                <p
                                    class="text-sm text-gray-500 mt-1"
                                >

                                    {{ $selectedExamSubject->exam?->exam_name ?? 'N/A' }}

                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Marks information --}}

                    <div class="flex flex-wrap gap-2">

                        <span
                            class="inline-flex items-center gap-2
                                   px-3 py-2 rounded-lg
                                   bg-blue-50 text-blue-700
                                   text-xs font-semibold"
                        >

                            📊 Full:

                            {{ $selectedExamSubject->full_marks }}

                        </span>


                        <span
                            class="inline-flex items-center gap-2
                                   px-3 py-2 rounded-lg
                                   bg-red-50 text-red-700
                                   text-xs font-semibold"
                        >

                            🎯 Pass:

                            {{ $selectedExamSubject->pass_marks }}

                        </span>


                        @if ($examDate)

                            <span
                                class="inline-flex items-center gap-2
                                       px-3 py-2 rounded-lg
                                       bg-green-50 text-green-700
                                       text-xs font-semibold"
                            >

                                📅

                                {{ $examDate->format('d M Y') }}

                            </span>

                        @endif

                    </div>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- RESULT ENTRY --}}
            {{-- ========================================================= --}}

            @if ($canEnterResults)


                @if ($students->isEmpty())

                    <div class="text-center py-16 px-6">

                        <div
                            class="w-16 h-16 mx-auto
                                   rounded-2xl bg-gray-50
                                   flex items-center
                                   justify-center text-3xl mb-4"
                        >

                            📭

                        </div>


                        <h3
                            class="text-lg font-semibold
                                   text-gray-800"
                        >

                            No Students Found

                        </h3>


                        <p class="text-gray-500 text-sm mt-1">

                            No students are enrolled in this section.

                        </p>

                    </div>


                @else


                    <form
                        method="POST"

                        action="{{
                            route(
                                'teacher.results.store',
                                $selectedExamSubject
                            )
                        }}"
                    >

                        @csrf


                        <div class="overflow-x-auto">

                            <table class="w-full">


                                {{-- TABLE HEADER --}}

                                <thead
                                    class="bg-gray-50"
                                >

                                    <tr
                                        class="border-b
                                               border-gray-200"
                                    >

                                        <th
                                            class="text-left py-4 px-5
                                                   text-xs font-semibold
                                                   text-gray-500 uppercase"
                                        >
                                            Roll
                                        </th>


                                        <th
                                            class="text-left py-4 px-5
                                                   text-xs font-semibold
                                                   text-gray-500 uppercase"
                                        >
                                            Student
                                        </th>


                                        <th
                                            class="text-left py-4 px-5
                                                   text-xs font-semibold
                                                   text-gray-500 uppercase"
                                        >
                                            Marks
                                        </th>


                                        <th
                                            class="text-left py-4 px-5
                                                   text-xs font-semibold
                                                   text-gray-500 uppercase"
                                        >
                                            Grade
                                        </th>


                                        <th
                                            class="text-left py-4 px-5
                                                   text-xs font-semibold
                                                   text-gray-500 uppercase"
                                        >
                                            Remarks
                                        </th>

                                    </tr>

                                </thead>


                                {{-- TABLE BODY --}}

                                <tbody>


                                    @foreach ($students as $index => $enrollment)

                                        @php

                                            $existingMark =
                                                $enrollment->result?->mark_obtained;

                                            $existingGrade =
                                                $enrollment->result?->grade;

                                            $existingRemarks =
                                                $enrollment->result?->remarks;

                                        @endphp


                                        <tr
                                            class="result-row
                                                   border-b border-gray-100
                                                   hover:bg-gray-50"
                                        >


                                            {{-- Student ID --}}

                                            <input
                                                type="hidden"

                                                name="results[{{ $index }}][student_id]"

                                                value="{{ $enrollment->student_id }}"
                                            >


                                            {{-- Roll Number --}}

                                            <td class="py-4 px-5">

                                                <span
                                                    class="inline-flex
                                                           items-center
                                                           justify-center
                                                           min-w-9 px-2.5 py-1
                                                           rounded-lg
                                                           bg-gray-100
                                                           text-gray-700
                                                           text-xs font-bold"
                                                >

                                                    {{ $enrollment->roll_no }}

                                                </span>

                                            </td>


                                            {{-- Student Name --}}

                                            <td class="py-4 px-5">

                                                <div
                                                    class="flex items-center gap-3"
                                                >

                                                    <div
                                                        class="w-9 h-9
                                                               rounded-full
                                                               bg-blue-50
                                                               flex
                                                               items-center
                                                               justify-center"
                                                    >

                                                        👨‍🎓

                                                    </div>


                                                    <span
                                                        class="text-sm
                                                               font-semibold
                                                               text-gray-800"
                                                    >

                                                        {{
                                                            $enrollment
                                                                ->student
                                                                ?->user
                                                                ?->name
                                                            ?? 'N/A'
                                                        }}

                                                    </span>

                                                </div>

                                            </td>


                                            {{-- MARKS --}}

                                            <td class="py-4 px-5">

                                                <input
                                                    type="number"

                                                    step="0.01"

                                                    min="0"

                                                    max="{{ $selectedExamSubject->full_marks }}"

                                                    name="results[{{ $index }}][mark_obtained]"

                                                    value="{{
                                                        old(
                                                            "results.$index.mark_obtained",
                                                            $existingMark
                                                        )
                                                    }}"

                                                    placeholder="0"

                                                    oninput="calculateResult(this)"

                                                    class="marks-input
                                                           w-28 rounded-lg
                                                           border-gray-300
                                                           focus:border-blue-500
                                                           focus:ring-blue-500"
                                                >

                                            </td>


                                            {{-- GRADE --}}

                                            <td class="py-4 px-5">

                                                <input
                                                    type="text"

                                                    readonly

                                                    name="results[{{ $index }}][grade]"

                                                    value="{{
                                                        old(
                                                            "results.$index.grade",
                                                            $existingGrade
                                                        )
                                                    }}"

                                                    class="grade-input
                                                           w-20 rounded-lg
                                                           border-gray-300
                                                           bg-gray-50
                                                           font-semibold"
                                                >

                                            </td>


                                            {{-- REMARKS --}}

                                            <td class="py-4 px-5">

                                                <input
                                                    type="text"

                                                    readonly

                                                    name="results[{{ $index }}][remarks]"

                                                    value="{{
                                                        old(
                                                            "results.$index.remarks",
                                                            $existingRemarks
                                                        )
                                                    }}"

                                                    class="remarks-input
                                                           w-full rounded-lg
                                                           border-gray-300
                                                           bg-gray-50"
                                                >

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        {{-- SAVE BUTTON --}}

                        <div
                            class="flex justify-end
                                   p-6 border-t border-gray-100"
                        >

                            <button
                                type="submit"

                                class="inline-flex items-center gap-2
                                       bg-blue-600
                                       hover:bg-blue-700
                                       text-white font-semibold
                                       px-6 py-2.5
                                       rounded-xl transition"
                            >

                                💾 Save Results

                            </button>

                        </div>

                    </form>

                @endif


            @else


                {{-- ========================================================= --}}
                {{-- RESULT LOCKED --}}
                {{-- ========================================================= --}}

                <div class="text-center py-16 px-6">

                    <div
                        class="w-20 h-20 mx-auto
                               rounded-2xl bg-orange-50
                               flex items-center
                               justify-center
                               text-4xl mb-5"
                    >

                        🔒

                    </div>


                    <h3
                        class="text-xl font-bold text-gray-800"
                    >

                        Result Entry Locked

                    </h3>


                    @if ($examDate)

                        <p
                            class="text-gray-500 mt-2"
                        >

                            Results can only be entered on or after the exam date.

                        </p>


                        <div
                            class="mt-5 inline-flex
                                   items-center gap-2
                                   px-4 py-2.5
                                   rounded-xl
                                   bg-orange-50
                                   text-orange-700
                                   font-semibold text-sm"
                        >

                            📅 Exam Date:

                            {{ $examDate->format('d M Y') }}

                        </div>

                    @else

                        <p
                            class="text-gray-500 mt-2"
                        >

                            Exam date has not been set yet.

                        </p>

                    @endif

                </div>

            @endif

        </div>


    {{-- ========================================================= --}}
    {{-- NO SUBJECT SELECTED --}}
    {{-- ========================================================= --}}

    @else

        <div
            class="bg-white rounded-2xl
                   shadow-md border border-gray-100
                   p-12 text-center"
        >

            <div
                class="w-16 h-16 mx-auto
                       rounded-2xl bg-blue-50
                       flex items-center
                       justify-center
                       text-3xl mb-4"
            >

                📝

            </div>


            <h3
                class="text-lg font-semibold
                       text-gray-800"
            >

                Select Exam and Subject

            </h3>


            <p
                class="text-gray-500 text-sm mt-1"
            >

                First select First Term, Second Term, Final Term,
                or another exam. Then select a subject.

            </p>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- AUTOMATIC GRADE CALCULATION --}}
    {{-- ========================================================= --}}

    <script>

        function calculateResult(markInput)
        {
            const row =
                markInput.closest('.result-row');


            if (!row)
            {
                return;
            }


            const gradeInput =
                row.querySelector('.grade-input');


            const remarksInput =
                row.querySelector('.remarks-input');


            const fullMarks =
                {{ $selectedExamSubject?->full_marks ?? 100 }};


            const marks =
                parseFloat(markInput.value);


            if (
                isNaN(marks) ||
                markInput.value === ''
            )
            {
                gradeInput.value = '';

                remarksInput.value = '';

                return;
            }


            if (marks < 0)
            {
                markInput.value = 0;

                return;
            }


            if (marks > fullMarks)
            {
                markInput.value = fullMarks;

                calculateResult(markInput);

                return;
            }


            const percentage =
                (marks / fullMarks) * 100;


            let grade = '';

            let remarks = '';


            if (percentage >= 90)
            {
                grade = 'A+';

                remarks = 'Excellent';
            }

            else if (percentage >= 80)
            {
                grade = 'A';

                remarks = 'Very Good';
            }

            else if (percentage >= 70)
            {
                grade = 'B+';

                remarks = 'Good';
            }

            else if (percentage >= 60)
            {
                grade = 'B';

                remarks = 'Satisfactory';
            }

            else if (percentage >= 50)
            {
                grade = 'C+';

                remarks = 'Above Average';
            }

            else if (percentage >= 40)
            {
                grade = 'C';

                remarks = 'Average';
            }

            else if (percentage >= 30)
            {
                grade = 'D';

                remarks = 'Needs Improvement';
            }

            else
            {
                grade = 'F';

                remarks = 'Fail';
            }


            gradeInput.value =
                grade;


            remarksInput.value =
                remarks;
        }


        document.addEventListener(
            'DOMContentLoaded',
            function ()
            {
                document
                    .querySelectorAll('.marks-input')
                    .forEach(function (input)
                    {
                        if (input.value !== '')
                        {
                            calculateResult(input);
                        }
                    });
            }
        );

    </script>

</x-layouts.teacher>
