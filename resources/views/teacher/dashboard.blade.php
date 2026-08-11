<x-layouts.teacher title="Teacher Dashboard">
    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- Welcome Section -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Welcome, {{ $teacher->user->name }}!</h1>
            <p class="text-gray-500">{{ now()->format('l, F j, Y') }}</p>
            <p class="text-sm text-gray-400 mt-1">{{ $teacher->school->name ?? 'No school assigned' }}</p>
        </div>

        <!-- Stats Cards with Icons -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-3xl">
                    📚
                </div>
                <div>
                    <p class="text-sm text-gray-500">Assigned Classes</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalClasses }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-purple-100 flex items-center justify-center text-3xl">
                    📖
                </div>
                <div>
                    <p class="text-sm text-gray-500">Subjects Teaching</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalSubjects }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-3xl">
                    📝
                </div>
                <div>
                    <p class="text-sm text-gray-500">Upcoming Exams</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $upcomingExams->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Column -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">My Classes & Subjects</h2>
                    </div>
                    <div class="p-5">
                        @if($assignments->isEmpty())
                            <div class="text-center py-8">
                                <div class="text-4xl mb-3">📋</div>
                                <p class="text-gray-500">No classes assigned yet.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="text-xs text-gray-500 uppercase tracking-wider border-b">
                                            <th class="py-2 px-3 font-semibold">Subject</th>
                                            <th class="py-2 px-3 font-semibold">Class</th>
                                            <th class="py-2 px-3 font-semibold">Section</th>
                                            <th class="py-2 px-3 font-semibold">Academic Year</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($assignments as $assignment)
                                            <tr class="border-b last:border-b-0 hover:bg-gray-50 transition">
                                                <td class="py-3 px-3 text-sm font-medium text-gray-800">
                                                    {{ $assignment->subject->subject_name ?? '-' }}
                                                </td>
                                                <td class="py-3 px-3 text-sm text-gray-600">
                                                    {{ $assignment->section->schoolClass->name ?? '-' }}
                                                </td>
                                                <td class="py-3 px-3 text-sm text-gray-600">
                                                    {{ $assignment->section->name ?? '-' }}
                                                </td>
                                                <td class="py-3 px-3 text-sm text-gray-600">
                                                    {{ $assignment->academicYear->name ?? '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">Latest Notices</h2>
                    </div>
                    <div class="p-5">
                        @if($notices->isEmpty())
                            <div class="text-center py-8">
                                <div class="text-4xl mb-3">🔔</div>
                                <p class="text-gray-500">No notices available.</p>
                            </div>
                        @else
                            <ul class="space-y-4">
                                @foreach($notices as $notice)
                                    <li class="border-b border-gray-100 last:border-0 pb-3 last:pb-0">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-sm flex-shrink-0 mt-0.5">
                                                📢
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-800">{{ $notice->title }}</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                    <p class="text-xs text-gray-500">{{ $notice->created_at->format('M d, Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Quick Actions</h3>
                <div class="grid grid-cols-3 gap-3">
                    <a href="{{ route('teacher.attendance.index') }}"
                       class="flex flex-col items-center justify-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-100">
                        <span class="text-2xl mb-1">📋</span>
                        <span class="text-xs font-medium text-blue-700">Attendance</span>
                    </a>
                    <a href="{{ route('teacher.subjects.index') }}"
                       class="flex flex-col items-center justify-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors border border-purple-100">
                        <span class="text-2xl mb-1">📚</span>
                        <span class="text-xs font-medium text-purple-700">Subjects</span>
                    </a>
                    <a href="{{ route('teacher.exams.index') }}"
                       class="flex flex-col items-center justify-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors border border-green-100">
                        <span class="text-2xl mb-1">📝</span>
                        <span class="text-xs font-medium text-green-700">Exams</span>
                    </a>
                </div>
            </div>

            <!-- Help & Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-lg">
                        💡
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Need Help?</p>
                        <p class="text-xs text-gray-500">Contact support</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500">
                    <span>🌡️ {{ round(25 - (now()->hour / 24) * 10) }}°C</span>
                    <span>🕐 {{ now()->format('g:i A') }}</span>
                </div>
            </div>
        </div>

    </div>
</x-layouts.teacher>
