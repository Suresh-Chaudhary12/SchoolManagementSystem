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
        $user = Auth::guard('teacher')->user();

        abort_unless($user, 403, 'No teacher profile linked to this account.');
        $teacher = $user->teacher;
        abort_unless($teacher,  403, 'No teacher profile linked to this account.');
        $assignments = TeacherAssignment::with(['section.schoolClass', 'subject', 'academicYear',])
            ->where('teacher_id', $teacher->id)
            ->where('school_id', $teacher->school_id)
            ->get();
        $sections = $assignments
            ->pluck('section')
            ->filter()
            ->unique('id')
            ->values();

        $selectedSection = null;
        $date = $request->input('date', now()->format('Y-m-d'));
        $students = collect();

        if ($request->filled('section_id')) {
            $selectedSection = $sections->firstWhere('id', $request->integer('section_id'));

            abort_unless($selectedSection, 403, 'You are not assigned to this section.');
             $academicYearId = $assignments
                ->where('section_id', $selectedSection->id)
                ->pluck('academic_year_id')
                ->first();
            $students = Enrollment::with('student.user','section.schoolClass')
                ->where('section_id', $selectedSection->id)
                ->where('status', 'active',$academicYearId)
                ->orderBy('roll_no')
                ->get();
                $attendance = StudentAttendance::whereIn(
                'enrollment_id',
                $students->pluck('id')
            )
            ->whereDate('date', $date)
            ->get()
            ->keyBy('enrollment_id');

            $students = $students->map(function ($enrollment) use ($attendance) {

                return (object) [
                    'enrollment' => $enrollment,
                    'attendance' => $attendance->get($enrollment->id),
                ];

                });
        }

        return view('teacher.attendance.index', compact('sections', 'selectedSection', 'date', 'students'));
    }

    public function store(Request $request, Section $section)
    {
        $user = Auth::guard('teacher')->user();
        abort_unless($user, 403);
        $teacher = $user->teacher;
        abort_unless($teacher, 403);

        $isAssigned = TeacherAssignment::where('teacher_id', $teacher->id)
            ->where('section_id', $section->id)
            ->where('school_id', $teacher->school_id)
            ->exists();

        abort_unless($teacher && $isAssigned, 403);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*.enrollment_id' => ['required', 'integer', 'exists:enrollments,id'],
            'attendance.*.status' => ['required', 'in:present,absent,late'],
        ]);

        DB::transaction(function () use ($validated, $teacher,$section) {
            $enrollmentIds = Enrollment::whereIn('id',
                collect($validated['attendance'])
                    ->pluck('enrollment_id')
            )
            ->where('section_id', $section->id)
            ->where('school_id', $teacher->school_id)
            ->pluck('id')
            ->toArray();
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
