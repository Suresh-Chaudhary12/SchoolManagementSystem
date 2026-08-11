<x-layouts.teacher title="Attendance">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📊 Take Attendance</h1>
        <p class="text-gray-500 mt-1">Mark daily attendance for your sections.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Section / Date Selector -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('teacher.attendance.index') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-600 mb-1">Class / Section</label>
                <select name="section_id" onchange="this.form.submit()"
                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">— Select a section —</option>
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}" @selected($selectedSection?->id === $section->id)>
                            {{ $section->schoolClass?->name ?? 'N/A' }} - {{ $section->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Date</label>
                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                    class="rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
        </form>
    </div>

    @if ($selectedSection)
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-wrap justify-between items-center mb-6 gap-2">
                <h3 class="text-lg font-semibold text-gray-800">
                    {{ $selectedSection->schoolClass?->name }} - {{ $selectedSection->name }}
                    · {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                </h3>
            </div>

            @if ($students->isEmpty())
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">📭</div>
                    <p class="text-gray-500">No active students enrolled in this section.</p>
                </div>
            @else
                <form method="POST" action="{{ route('teacher.attendance.store', $selectedSection) }}">
                    @csrf
                    <input type="hidden" name="date" value="{{ $date }}">

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Roll</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $index => $row)
                                    @php $current = $row->attendance?->status ?? 'present'; @endphp
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <input type="hidden" name="attendance[{{ $index }}][enrollment_id]" value="{{ $row->enrollment->id }}">
                                        <td class="py-3 px-3 text-sm text-gray-600">{{ $row->enrollment->roll_no }}</td>
                                        <td class="py-3 px-3 text-sm text-gray-800 font-medium">
                                            {{ $row->enrollment->student?->user?->name ?? 'N/A' }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <div class="flex gap-3">
                                                @foreach (['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late'] as $value => $label)
                                                    <label class="flex items-center gap-1.5 text-sm cursor-pointer">
                                                        <input type="radio"
                                                            name="attendance[{{ $index }}][status]"
                                                            value="{{ $value }}"
                                                            @checked(old("attendance.$index.status", $current) === $value)
                                                            class="text-blue-600 focus:ring-blue-500">
                                                        {{ $label }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-xl transition">
                            Save Attendance
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-4xl mb-3">📊</div>
            <p class="text-gray-500">Select a section above to take attendance.</p>
        </div>
    @endif

</x-layouts.teacher>
