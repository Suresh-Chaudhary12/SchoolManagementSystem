<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\StudentAttendance;
use App\Models\Section;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $teacher = Auth::user()->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        $sections = Section::with('schoolClass')
            ->whereIn('id', TeacherAssignment::where('teacher_id', $teacher->id)->pluck('section_id')->unique())
            ->get();

        $selectedSection = null;
        $date = $request->input('date', now()->format('Y-m-d'));
        $students = collect();

        if ($request->filled('section_id')) {
            $selectedSection = $sections->firstWhere('id', $request->integer('section_id'));

            abort_unless($selectedSection, 403, 'You are not assigned to this section.');

            $students = Enrollment::with('student.user')
                ->where('section_id', $selectedSection->id)
                ->where('status', 'active')
                ->orderBy('roll_no')
                ->get()
                ->map(function ($enrollment) use ($date) {
                    $existing = StudentAttendance::where('enrollment_id', $enrollment->id)
                        ->whereDate('date', $date)
                        ->first();

                    return (object) [
                        'enrollment' => $enrollment,
                        'attendance' => $existing,
                    ];
                });
        }

        return view('teacher.attendance.index', compact('sections', 'selectedSection', 'date', 'students'));
    }

    public function store(Request $request, Section $section)
    {
        $teacher = Auth::user()->teacher;

        $isAssigned = TeacherAssignment::where('teacher_id', $teacher->id)
            ->where('section_id', $section->id)
            ->exists();

        abort_unless($teacher && $isAssigned, 403);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*.enrollment_id' => ['required', 'integer', 'exists:enrollments,id'],
            'attendance.*.status' => ['required', 'in:present,absent,late'],
        ]);

        DB::transaction(function () use ($validated, $teacher) {
            foreach ($validated['attendance'] as $row) {
                StudentAttendance::updateOrCreate(
                    [
                        'enrollment_id' => $row['enrollment_id'],
                        'date' => $validated['date'],
                    ],
                    [
                        'teacher_id' => $teacher->id,
                        'school_id' => $teacher->school_id,
                        'status' => $row['status'],
                    ]
                );
            }
        });

        return redirect()
            ->route('teacher.attendance.index', ['section_id' => $section->id, 'date' => $validated['date']])
            ->with('success', 'Attendance saved successfully.');
    }
}
