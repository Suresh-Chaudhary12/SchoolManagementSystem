<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Get the authenticated user
        $user = Auth::user();

        // Get the student associated with the user
        $student = Student::where('user_id', $user->id)->first();

        // If student doesn't exist, redirect or show error
        if (!$student) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile not found.');
        }

        // Get student's enrollments
        $enrollments = $student->enrollments()
            ->with(['academicYear',  'section'])
            ->get();

        // if ($enrollments->isEmpty()) {
        //     return view('student.attendance', [
        //         'student' => $student,
        //         'enrollments' => $enrollments,
        //         'academicYears' => AcademicYear::all(),
        //         'subjects' => collect(),
        //         'attendanceRecords' => collect(),
        //         'summary' => [
        //             'present' => 0,
        //             'absent' => 0,
        //             'leave' => 0,
        //             'total' => 0,
        //             'percentage' => 0,
        //         ],
        //         'filters' => [
        //             'academic_year_id' => null,
        //             'month' => null,
        //             'subject_id' => null,
        //             'status' => null,
        //         ],
        //     ]);
        // }

        $academicYears = $enrollments
            ->pluck('academicYear')
            ->filter()
            ->unique('id')
            ->sortByDesc('id')
            ->values();

             $attendanceQuery = StudentAttendance::query()
            ->whereIn(
                'enrollment_id',
                $enrollments->pluck('id')
            )
            ->with([
                'enrollment.academicYear',
                'enrollment.section',
                'teacher',
            ]);
              if ($request->filled('academic_year_id')) {

            $enrollmentIds = $enrollments
                ->where(
                    'academic_year_id',
                    $request->academic_year_id
                )
                ->pluck('id');

            $attendanceQuery->whereIn(
                'enrollment_id',
                $enrollmentIds
            );
        }
        if ($request->filled('month')) {

            $attendanceQuery->whereMonth(
                'date',
                $request->month
            );
        }
          if ($request->filled('status')) {

            $attendanceQuery->where(
                'status',
                $request->status
            );
        }


        // Get attendance records
        $attendanceRecords = $attendanceQuery->orderBy('date', 'desc')->get();

        // Calculate summary
        $total = $attendanceRecords->count();
        $present = $attendanceRecords->where('status', 'present')->count();
        $absent = $attendanceRecords->where('status', 'absent')->count();
        $leave = $attendanceRecords->where('status', 'leave')->count();

        // Calculate percentage safely
        $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

        $summary = [
            'present' => $present,
            'absent' => $absent,
            'leave' => $leave,
            'total' => $total,
            'percentage' => $percentage,
        ];

        // Get filter values for dropdowns
        $filters = [
            'academic_year_id' => $request->academic_year_id,
            'month' => $request->month,
            'subject_id' => $request->subject_id,
            'status' => $request->status,
        ];

       return view('student.attendance', [
            'student' => $student,
            'enrollments' => $enrollments,
            'academicYears' => $academicYears,
            'attendanceRecords' => $attendanceRecords,
            'summary' => $summary,
            'filters' => $filters,
        ]);
    }
}
