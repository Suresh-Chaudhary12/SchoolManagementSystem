<x-layouts.teacher title="Attendance">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Page Header --}}
        <div class="mb-8">
            <div class="flex items-center gap-4">

                <div
                    class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">
                    📊
                </div>

                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Take Attendance
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Mark daily attendance for your students.
                    </p>
                </div>

            </div>
        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div
                class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">

                <span class="text-xl">✓</span>

                <p class="font-medium">
                    {{ session('success') }}
                </p>

            </div>
        @endif


        {{-- Validation Errors --}}
        @if ($errors->any())
            <div
                class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">

                <div class="flex items-start gap-3">

                    <span class="text-xl">⚠️</span>

                    <div>
                        <p class="font-semibold mb-1">
                            Please fix the following errors:
                        </p>

                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                </div>

            </div>
        @endif


        {{-- Section / Date Selector --}}
        <div
            class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">

            <div class="flex items-center gap-3 mb-6">

                <div
                    class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center">
                    📚
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Attendance Details
                    </h2>

                    <p class="text-sm text-gray-500">
                        Select your assigned section and attendance date.
                    </p>
                </div>

            </div>


            <form
                method="GET"
                action="{{ route('teacher.attendance.index') }}"
                class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-4 items-end">

                {{-- Section --}}
                <div>

                    <label
                        for="section_id"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Class / Section
                    </label>

                    <select
                        id="section_id"
                        name="section_id"
                        onchange="this.form.submit()"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3">

                        <option value="">
                            — Select a section —
                        </option>

                        @foreach ($sections as $section)

                            <option
                                value="{{ $section->id }}"
                                @selected($selectedSection?->id === $section->id)>

                                {{ $section->schoolClass?->name ?? 'N/A' }}
                                - Section {{ $section->name }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Date --}}
                <div>

                    <label
                        for="date"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Date
                    </label>

                    <input
                        id="date"
                        type="date"
                        name="date"
                        value="{{ $date }}"
                        onchange="this.form.submit()"
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 py-3">

                </div>

            </form>

        </div>


        {{-- Attendance Section --}}
        @if ($selectedSection)

            {{-- Summary Header --}}
            <div
                class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">

                <div
                    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>

                        <div class="flex items-center gap-2 mb-2">

                            <span
                                class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ $selectedSection->schoolClass?->name ?? 'Class' }}
                            </span>

                            <span
                                class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">
                                Section {{ $selectedSection->name }}
                            </span>

                        </div>

                        <h2 class="text-xl font-bold text-gray-800">
                            Attendance
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            {{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}

                        </p>

                    </div>


                    @if (!$students->isEmpty())

                        <div
                            class="flex flex-wrap items-center gap-2 text-sm">

                            <span
                                id="studentTotal"
                                class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium">
                                👥 {{ $students->count() }} Students
                            </span>

                            <span
                                id="presentSummary"
                                class="px-3 py-2 rounded-lg bg-green-50 text-green-700 font-medium">
                                ✓ Present: 0
                            </span>

                            <span
                                id="absentSummary"
                                class="px-3 py-2 rounded-lg bg-red-50 text-red-700 font-medium">
                                ✕ Absent: 0
                            </span>

                            <span
                                id="lateSummary"
                                class="px-3 py-2 rounded-lg bg-yellow-50 text-yellow-700 font-medium">
                                ⏰ Late: 0
                            </span>

                        </div>

                    @endif

                </div>

            </div>


            {{-- Students --}}
            @if ($students->isEmpty())

                <div
                    class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">

                    <div
                        class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center text-3xl mx-auto mb-4">
                        📭
                    </div>

                    <h3 class="text-lg font-semibold text-gray-800">
                        No Students Found
                    </h3>

                    <p class="text-gray-500 mt-1">
                        No active students are enrolled in this section.
                    </p>

                </div>

            @else

                <form
                    id="attendanceForm"
                    method="POST"
                    action="{{ route('teacher.attendance.store', $selectedSection) }}">

                    @csrf

                    <input
                        type="hidden"
                        name="date"
                        value="{{ $date }}">


                    {{-- Student Card --}}
                    <div
                        class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                        {{-- Table Header --}}
                        <div
                            class="px-6 py-5 border-b border-gray-200">

                            <div
                                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">
                                        Student List
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Select attendance status for each student.
                                    </p>
                                </div>


                                {{-- Mark All Present --}}
                                <button
                                    type="button"
                                    id="markAllPresent"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 active:scale-95 transition">

                                    ✓ Mark All Present

                                </button>

                            </div>

                        </div>


                        {{-- Search --}}
                        <div
                            class="px-6 py-4 bg-gray-50 border-b border-gray-200">

                            <div class="relative max-w-md">

                                <span
                                    class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                    🔍
                                </span>

                                <input
                                    type="text"
                                    id="studentSearch"
                                    placeholder="Search student or roll number..."
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            </div>

                        </div>


                        {{-- Student Table --}}
                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[800px]">

                                <thead class="bg-gray-50">

                                    <tr>

                                        <th
                                            class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            #
                                        </th>

                                        <th
                                            class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            Roll No.
                                        </th>

                                        <th
                                            class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            Student
                                        </th>

                                        <th
                                            class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            Attendance Status
                                        </th>

                                    </tr>

                                </thead>


                                <tbody id="studentTableBody">

                                    @foreach ($students as $index => $row)

                                        @php
                                            $current = $row->attendance?->status ?? 'present';
                                        @endphp

                                        <tr
                                            class="student-row border-t border-gray-100 hover:bg-gray-50 transition"
                                            data-search="{{ strtolower(
                                                ($row->enrollment->roll_no ?? '') .
                                                ' ' .
                                                ($row->enrollment->student?->user?->name ?? '')
                                            ) }}">

                                            {{-- Index --}}
                                            <td
                                                class="py-4 px-6 text-sm text-gray-500 font-medium align-middle">

                                                {{ $loop->iteration }}

                                            </td>


                                            {{-- Roll Number --}}
                                            <td
                                                class="py-4 px-6 align-middle">

                                                <input
                                                    type="hidden"
                                                    name="attendance[{{ $index }}][enrollment_id]"
                                                    value="{{ $row->enrollment->id }}">

                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold">

                                                    {{ $row->enrollment->roll_no }}

                                                </span>

                                            </td>


                                            {{-- Student --}}
                                            <td
                                                class="py-4 px-6 align-middle">

                                                <div class="flex items-center gap-3">

                                                    <div
                                                        class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">

                                                        {{ strtoupper(
                                                            substr(
                                                                $row->enrollment->student?->user?->name ?? 'N',
                                                                0,
                                                                1
                                                            )
                                                        ) }}

                                                    </div>

                                                    <div>

                                                        <p
                                                            class="text-sm font-semibold text-gray-800">

                                                            {{ $row->enrollment->student?->user?->name ?? 'N/A' }}

                                                        </p>

                                                        <p
                                                            class="text-xs text-gray-400">
                                                            Enrollment #{{ $row->enrollment->id }}
                                                        </p>

                                                    </div>

                                                </div>

                                            </td>


                                            {{-- Status --}}
                                            <td
                                                class="py-4 px-6 align-middle">

                                                <div class="flex flex-wrap gap-2">

                                                    {{-- Present --}}
                                                    <label class="cursor-pointer">

                                                        <input
                                                            type="radio"
                                                            name="attendance[{{ $index }}][status]"
                                                            value="present"
                                                            @checked(
                                                                old("attendance.$index.status", $current) === 'present'
                                                            )
                                                            class="status-radio peer sr-only"
                                                            data-status="present">

                                                        <span
                                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium border
                                                            border-green-200 bg-green-50 text-green-700
                                                            peer-checked:bg-green-600
                                                            peer-checked:text-white
                                                            peer-checked:border-green-600
                                                            transition">

                                                            ✓ Present

                                                        </span>

                                                    </label>


                                                    {{-- Absent --}}
                                                    <label class="cursor-pointer">

                                                        <input
                                                            type="radio"
                                                            name="attendance[{{ $index }}][status]"
                                                            value="absent"
                                                            @checked(
                                                                old("attendance.$index.status", $current) === 'absent'
                                                            )
                                                            class="status-radio peer sr-only"
                                                            data-status="absent">

                                                        <span
                                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium border
                                                            border-red-200 bg-red-50 text-red-700
                                                            peer-checked:bg-red-600
                                                            peer-checked:text-white
                                                            peer-checked:border-red-600
                                                            transition">

                                                            ✕ Absent

                                                        </span>

                                                    </label>


                                                    {{-- Late --}}
                                                    <label class="cursor-pointer">

                                                        <input
                                                            type="radio"
                                                            name="attendance[{{ $index }}][status]"
                                                            value="late"
                                                            @checked(
                                                                old("attendance.$index.status", $current) === 'late'
                                                            )
                                                            class="status-radio peer sr-only"
                                                            data-status="late">

                                                        <span
                                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium border
                                                            border-yellow-200 bg-yellow-50 text-yellow-700
                                                            peer-checked:bg-yellow-500
                                                            peer-checked:text-white
                                                            peer-checked:border-yellow-500
                                                            transition">

                                                            ⏰ Late

                                                        </span>

                                                    </label>

                                                </div>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        {{-- Bottom Save Bar --}}
                        <div
                            class="px-6 py-5 border-t border-gray-200 bg-gray-50">

                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                <div>

                                    <p
                                        class="text-sm font-semibold text-gray-700">
                                        Attendance Summary
                                    </p>

                                    <p
                                        id="bottomSummary"
                                        class="text-sm text-gray-500 mt-1">
                                        0 students marked
                                    </p>

                                </div>


                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 active:scale-95 transition">

                                    💾 Save Attendance

                                </button>

                            </div>

                        </div>

                    </div>

                </form>

            @endif

        @else

            {{-- Empty State --}}
            <div
                class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">

                <div
                    class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mx-auto mb-4">
                    📊
                </div>

                <h3 class="text-lg font-semibold text-gray-800">
                    Ready to Take Attendance?
                </h3>

                <p class="text-gray-500 mt-1">
                    Select a section above to view enrolled students.
                </p>

            </div>

        @endif

    </div>


    {{-- JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const markAllButton = document.getElementById('markAllPresent');
            const searchInput = document.getElementById('studentSearch');
            const studentRows = document.querySelectorAll('.student-row');
            const radios = document.querySelectorAll('.status-radio');

            const presentSummary = document.getElementById('presentSummary');
            const absentSummary = document.getElementById('absentSummary');
            const lateSummary = document.getElementById('lateSummary');
            const bottomSummary = document.getElementById('bottomSummary');


            function updateSummary() {

                let present = 0;
                let absent = 0;
                let late = 0;
                let marked = 0;
                let total = 0;

                const groups = {};

                radios.forEach(function (radio) {

                    if (!groups[radio.name]) {
                        groups[radio.name] = [];
                    }

                    groups[radio.name].push(radio);

                });


                Object.values(groups).forEach(function (group) {

                    total++;

                    const selected = group.find(function (radio) {
                        return radio.checked;
                    });

                    if (!selected) {
                        return;
                    }

                    marked++;

                    if (selected.value === 'present') {
                        present++;
                    }

                    if (selected.value === 'absent') {
                        absent++;
                    }

                    if (selected.value === 'late') {
                        late++;
                    }

                });


                if (presentSummary) {
                    presentSummary.textContent = `✓ Present: ${present}`;
                }

                if (absentSummary) {
                    absentSummary.textContent = `✕ Absent: ${absent}`;
                }

                if (lateSummary) {
                    lateSummary.textContent = `⏰ Late: ${late}`;
                }

                if (bottomSummary) {
                    bottomSummary.textContent =
                        `${marked} of ${total} students marked`;
                }
            }


            // Update summary when status changes
            radios.forEach(function (radio) {

                radio.addEventListener('change', updateSummary);

            });


            // Mark all present
            if (markAllButton) {

                markAllButton.addEventListener('click', function () {

                    const presentRadios =
                        document.querySelectorAll(
                            '.status-radio[data-status="present"]'
                        );

                    presentRadios.forEach(function (radio) {

                        radio.checked = true;

                    });

                    updateSummary();

                });

            }


            // Student search
            if (searchInput) {

                searchInput.addEventListener('input', function () {

                    const keyword =
                        this.value.toLowerCase().trim();

                    studentRows.forEach(function (row) {

                        const searchText =
                            row.dataset.search || '';

                        if (searchText.includes(keyword)) {

                            row.style.display = '';

                        } else {

                            row.style.display = 'none';

                        }

                    });

                });

            }


            // Initial summary
            updateSummary();

        });
    </script>

</x-layouts.teacher>
