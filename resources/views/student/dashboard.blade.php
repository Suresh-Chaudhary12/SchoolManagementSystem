<x-layouts.student title="Dashboard">

    @if(isset($enrollmentPending) && $enrollmentPending)
    <div class="mb-6 rounded-lg border border-yellow-300 bg-yellow-50 p-4">
        <h3 class="font-semibold text-yellow-800">
            ⏳ Enrollment Pending
        </h3>
        <p class="mt-2 text-yellow-700">
            Your enrollment is currently being processed by the school administration.
            Please log in again after some time. If the issue persists, kindly contact your school.
        </p>
    </div>
@else
    <!-- Welcome Section -->
    <div class="mb-8">
        <div
            class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 md:p-8 text-white relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/4"></div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold mb-2">
                        Welcome back, {{ Auth::user()?->name ?? 'Student' }}! 👋
                    </h1>
                    <p class="text-blue-100 text-sm md:text-base">{{ \Carbon\Carbon::now()->format('l, F j, Y') }}</p>
                    <div class="flex flex-wrap gap-2 md:gap-4 mt-3">
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-xs md:text-sm">
                           Class {{ $enrollment?->section?->schoolClass?->name ?? 'N/A' }}
                        </span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-xs md:text-sm">
                            📚 Roll: {{ $enrollment?->roll_no ?? 'N/A' }}
                        </span>
                        <span
                            class="bg-white/20 backdrop-blur-sm px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-xs md:text-sm">
                            🏫 {{ $enrollment?->section?->schoolClass?->school?->name ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
        <!-- Attendance Card -->
        <div
            class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-blue-500 group">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-gray-500 text-sm font-medium">Attendance</p>
                    <h2 class="text-3xl font-bold mt-1 text-blue-600 group-hover:text-blue-700 transition">
                        {{ $attendancePercentage ?? 95 }}%
                    </h2>
                    <div class="mt-3 w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2.5 rounded-full transition-all duration-1000"
                            style="width: {{ $attendancePercentage ?? 95 }}%">
                        </div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400 mt-1.5">
                        <span>✅ Present: {{ $presentDays ?? 38 }}</span>
                        <span>❌ Absent: {{ $absentDays ?? 2 }}</span>
                    </div>
                </div>
                <div class="text-3xl opacity-20 group-hover:opacity-40 transition">📊</div>
            </div>
        </div>

        <!-- Subjects Card -->
        <div
            class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-green-500 group">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Subjects</p>
                    <h2 class="text-3xl font-bold mt-1 text-green-600 group-hover:text-green-700 transition">
                        {{ isset($student) ? $student->results->pluck('examSubject.subject.id')->unique()->count() : 0 }}
                    </h2>
                                        <a href="{{ route('student.subjects') }}"
                        class="text-sm text-green-600 hover:text-green-700 font-medium inline-block mt-1 group-hover:translate-x-1 transition">
                        View all →
                    </a>
                </div>
                <div class="text-3xl opacity-20 group-hover:opacity-40 transition">📚</div>
            </div>
        </div>

        <!-- Exams Card -->
        <div
            class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-orange-500 group">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Upcoming Exams</p>
                    <h2 class="text-3xl font-bold mt-1 text-orange-500 group-hover:text-orange-600 transition">
                        {{ $upcomingExams->count() ?? 0 }}
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Next: <span
                            class="font-medium text-gray-700">{{ optional($upcomingExams->first())->title ?? 'No Upcoming Exam' }}</span>
                    </p>
                    <a href="#"
                        class="text-sm text-orange-500 hover:text-orange-600 font-medium inline-block mt-1 group-hover:translate-x-1 transition">
                        View schedule →
                    </a>
                </div>
                <div class="text-3xl opacity-20 group-hover:opacity-40 transition">📝</div>
            </div>
        </div>

        <!-- Notices Card -->
        <div
            class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-purple-500 group">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Notices</p>
                    <h2 class="text-3xl font-bold mt-1 text-purple-600 group-hover:text-purple-700 transition">
                        {{ $notices->count() ?? 0 }}
                    </h2>
                    <a href="{{ route('student.notices') }}"
                        class="text-sm text-purple-600 hover:text-purple-700 font-medium inline-block mt-1 group-hover:translate-x-1 transition">
                        View all →
                    </a>
                </div>
                <div class="text-3xl opacity-20 group-hover:opacity-40 transition">📢</div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Recent Notices -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-800">📋 Recent Notices</h3>
                <a href="{{ route('student.notices') }}"
                    class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                    View all →
                </a>
            </div>

            @if (isset($notices) && $notices->count() > 0)
                <div class="space-y-3 max-h-72 overflow-y-auto pr-2">
                    @foreach ($notices as $notice)
                        <div
                            class="flex items-start gap-4 p-3 hover:bg-gray-50 rounded-xl transition-all duration-200 group cursor-pointer">
                            <div
                                class="w-2 h-2 mt-2 rounded-full flex-shrink-0 {{ isset($notice->is_unread) && $notice->is_unread ? 'bg-blue-500 animate-pulse' : 'bg-gray-300' }}">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 group-hover:text-blue-600 transition truncate">
                                    {{ $notice->title ?? 'Untitled' }}
                                </p>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-400 mt-1">
                                    <span>{{ isset($notice->created_at) ? $notice->created_at->format('M d, Y') : 'N/A' }}</span>
                                    <span>•</span>
                                    <span
                                        class="px-2 py-0.5 bg-gray-100 rounded-full">{{ $notice->category ?? 'General' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">📭</div>
                    <p class="text-gray-500">No recent notices available</p>
                </div>
            @endif
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">⚡ Quick Actions</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('student.attendance') }}"
                        class="bg-blue-50 hover:bg-blue-100 p-3 rounded-xl text-center transition-all duration-200 group hover:scale-105">
                        <div class="text-2xl mb-1 group-hover:scale-110 transition">📊</div>
                        <p class="text-xs font-medium text-blue-700">Attendance</p>
                    </a>
                    <a href="{{ route('student.results') }}"
                        class="bg-green-50 hover:bg-green-100 p-3 rounded-xl text-center transition-all duration-200 group hover:scale-105">
                        <div class="text-2xl mb-1 group-hover:scale-110 transition">📝</div>
                        <p class="text-xs font-medium text-green-700">Results</p>
                    </a>
                    <a href="#"
                        class="bg-orange-50 hover:bg-orange-100 p-3 rounded-xl text-center transition-all duration-200 group hover:scale-105">
                        <div class="text-2xl mb-1 group-hover:scale-110 transition">📅</div>
                        <p class="text-xs font-medium text-orange-700">Exams</p>
                    </a>

                    <a href="{{ route('student.fees') }}"
                        class="bg-red-50 hover:bg-red-100 p-3 rounded-xl text-center transition-all duration-200 group hover:scale-105">
                        <div class="text-2xl mb-1 group-hover:scale-110 transition">💰</div>
                        <p class="text-xs font-medium text-red-700">Fees</p>
                    </a>
                </div>
            </div>

            <!-- Fee Status -->
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">💰 Fee Status</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 text-sm">Total Fees</span>
                        <span class="font-semibold text-gray-800">${{ number_format($totalFees ?? 5000, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 text-sm">Paid</span>
                        <span class="font-semibold text-green-600">${{ number_format($paidFees ?? 3500, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-gray-200 pt-2">
                        <span class="text-gray-600 text-sm font-medium">Due</span>
                        <span class="font-semibold text-red-600">${{ number_format($dueFees ?? 1500, 2) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5 mt-2">
                        @php
                            $total = $totalFees ?? 5000;
                            $paid = $paidFees ?? 3500;
                            $feePercentage = $total > 0 ? ($paid / $total) * 100 : 0;
                        @endphp
                        <div class="bg-gradient-to-r from-green-500 to-green-600 h-2.5 rounded-full transition-all duration-1000"
                            style="width: {{ $feePercentage }}%">
                        </div>
                    </div>
                    <a href="{{ route('student.fees') }}"
                        class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-block mt-2 hover:underline">
                        Pay now →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Upcoming Exams -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">📅 Upcoming Exams</h3>
                <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                    View all →
                </a>
            </div>

            @if (isset($upcomingExams) && $upcomingExams->count() > 0)
                <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                    @foreach ($upcomingExams as $exam)
                        <div
                             class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition-all duration-200">
                            <div>
                                <p class="font-medium text-gray-800">{{ $exam->title ?? 'Untitled Exam' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ isset($exam->start_date) ? \Carbon\Carbon::parse($exam->start_date)->format('d M Y') : 'Date TBA' }}
                                </p>
                            </div>
                            <span class="text-sm font-semibold text-orange-600 bg-orange-50 px-3 py-1 rounded-full">
                                {{ isset($exam->start_date) ? now()->diffInDays($exam->start_date) : 'TBD' }} Days Left
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="text-4xl mb-3">🎉</div>
                    <p class="text-gray-500">No upcoming exams</p>
                    <p class="text-sm text-gray-400 mt-1">Enjoy your break!</p>
                </div>
            @endif
        </div>

        <!-- Results Summary -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6">
            <div class="flex flex-wrap justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">🏆 Recent Results</h3>
                <a href="{{ route('student.results') }}"
                    class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">
                    View all results →
                </a>
            </div>

            @if (isset($results) && $results->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th
                                    class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Subject</th>
                                <th
                                    class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Exam</th>
                                <th
                                    class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Marks</th>
                                <th
                                    class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Grade</th>
                                <th
                                    class="text-left py-3 px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results->take(5) as $result)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-all duration-200">
                                    <td class="py-3 px-3 text-sm text-gray-600">
                                        {{ $result->examSubject?->exam?->exam_name ?? 'N/A' }}
                                    </td>
                                    <td class="py-3 px-3 text-sm text-gray-600">
                                        {{ $result->examSubject?->exam?->exam_name ?? 'N/A' }}
                                    </td>
                                    <td class="py-3 px-3 text-sm font-semibold text-gray-800">
                                        {{ $result->mark_obtained ?? 0 }}
                                    </td>
                                    <td>
                                        {{ $result->grade ?? 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $result->remarks ?? 'N/A' }}
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">📊</div>
                    <p class="text-gray-500">No results available yet</p>
                    <p class="text-sm text-gray-400 mt-1">Results will appear here once published</p>
                </div>
            @endif
        </div>
    </div>
@endif

</x-layouts.student>
