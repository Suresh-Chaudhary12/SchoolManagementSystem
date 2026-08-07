<x-frontend-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">

        <h1 class="text-2xl font-bold mb-1">Welcome, {{ $teacher->user->name }}</h1>
        <p class="text-gray-500 mb-6">{{ $teacher->school->name ?? 'No school assigned' }}</p>

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-sm text-gray-500">Assigned Classes</p>
                <p class="text-2xl font-bold">{{ $totalClasses }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-sm text-gray-500">Subjects Teaching</p>
                <p class="text-2xl font-bold">{{ $totalSubjects }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-sm text-gray-500">Upcoming Exams</p>
                <p class="text-2xl font-bold">{{ $upcomingExams->count() }}</p>
            </div>
        </div>

        {{-- Assignments --}}
        <div class="bg-white rounded-lg shadow p-5 mb-8">
            <h2 class="text-lg font-semibold mb-4">My Classes & Subjects</h2>

            @if($assignments->isEmpty())
                <p class="text-gray-500">No classes assigned yet.</p>
            @else
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-sm text-gray-500">
                            <th class="py-2">Subject</th>
                            <th class="py-2">Class</th>
                            <th class="py-2">Section</th>
                            <th class="py-2">Academic Year</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                            <tr class="border-b">
                                <td class="py-2">{{ $assignment->subject->subject_name ?? '-' }}</td>
                                <td class="py-2">{{ $assignment->section->schoolClass->name ?? '-' }}</td>
                                <td class="py-2">{{ $assignment->section->name ?? '-' }}</td>
                                <td class="py-2">{{ $assignment->academicYear->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Notices --}}
        <div class="bg-white rounded-lg shadow p-5">
            <h2 class="text-lg font-semibold mb-4">Latest Notices</h2>

            @if($notices->isEmpty())
                <p class="text-gray-500">No notices available.</p>
            @else
                <ul class="space-y-3">
                    @foreach($notices as $notice)
                        <li class="border-b pb-2">
                            <p class="font-medium">{{ $notice->title }}</p>
                            <p class="text-sm text-gray-500">{{ $notice->created_at->format('M d, Y') }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </div>
</x-frontend-layout>