<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Exam;

use App\Models\Notice;
use App\Models\Result;

use App\Models\StudentAttendance;


class StudentController extends Controller
{
    /**
     * Show the student dashboard
     */
    public function dashboard()
    {
          $student = auth()->user()->student()->with([
        'user',
        'school',
        'results.examSubject.subject',
        'results.examSubject.exam',
        'fees',
        'enrollments.section.schoolClass',
        'enrollments.academicYear',
    ])->first();

        if (!$student) {
            abort(404, 'Student profile not found.');
        }
     $enrollment = Enrollment::where('student_id', $student->id)
    ->latest()
    ->first();

   if (! $enrollment) {
    return view('student.dashboard', [
        'student' => $student,
        'enrollment' => null,
        'enrollmentPending' => true,

        'attendancePercentage' => 0,
        'presentDays' => 0,
        'absentDays' => 0,

        'results' => collect(),
        'notices' => Notice::latest()->take(5)->get(),
        'upcomingExams' => collect(),

        'totalFees' => 0,
        'paidFees' => 0,
        'dueFees' => 0,
    ]);
}

// Attendance
$attendance = StudentAttendance::where('enrollment_id', $enrollment->id);

$presentDays = (clone $attendance)
    ->where('status', 'present')
    ->count();

$absentDays = (clone $attendance)
    ->where('status', 'absent')
    ->count();

$totalDays = $presentDays + $absentDays;

$attendancePercentage = $totalDays > 0
    ? round(($presentDays / $totalDays) * 100, 2)
    : 0;

// Results
$results = Result::with([
    'examSubject.subject',
    'examSubject.exam',
])
->where('student_id', $student->id)
->latest()
->get();

// Notices
$notices = Notice::latest()
    ->take(5)
    ->get();

$totalFees = $student->fees()->sum('amount');

$paidFees = $student->fees()
    ->where('paid_status', 'paid')
    ->sum('amount');

$dueFees = $student->fees()
    ->where('paid_status', 'pending')
    ->sum('amount');

    $upcomingExams = Exam::with('examSubjects.subject')
    ->where('school_id', $student->school_id)
    ->whereDate('start_date', '>=', now())
    ->orderBy('start_date')
    ->take(5)
    ->get();

            return view('student.dashboard', [
    'student' => $student,
    'enrollment' => $enrollment,

    'presentDays' => $presentDays,
    'absentDays' => $absentDays,
    'attendancePercentage' => $attendancePercentage,

    'results' => $results,
    'notices' => $notices,
    'totalFees' => $totalFees,
    'paidFees' => $paidFees,
    'dueFees' => $dueFees,
    'upcomingExams' => $upcomingExams,
]);


    }

    /**
     * Show the student profile
     */
    public function profile()
    {
        return view('student.profile');
    }

    /**
     * Show the student attendance
     */
    public function attendance()
    {
        return view('student.attendance');
    }

    /**
     * Show the student results
     */
    public function results()
    {
        return view('student.results');
    }

    /**
     * Show the student fees
     */
    public function fees()
    {
        return view('student.fees');
    }

    /**
     * Show the student notices
     */
    public function notices()
    {
        return view('student.notices');
    }
}
