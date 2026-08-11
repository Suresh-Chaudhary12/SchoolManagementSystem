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
        
        $user = auth('student')->user();
        

    if (!$user) {
        return redirect()->route('login');
    }
          $student = $user->student()->with([
        'user',
        'school',
       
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

        
        'results' => collect(),
        'notices' => Notice::latest()->take(5)->get(),
        'upcomingExams' => collect(),

       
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
    ->whereIn('paid_status', ['unpaid', 'partial'])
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
     * Resolve the logged-in student, or abort with 404 if the profile is missing.
     */
    private function currentStudent()
    {
        $student = auth('student')->user()?->student()->with(['user', 'school'])->first();

        abort_unless($student, 404, 'Student profile not found.');

        return $student;
    }

    /**
     * Show the student profile
     */
    public function profile()
    {
        $student = $this->currentStudent();

        $enrollment = Enrollment::with(['section.schoolClass', 'academicYear'])
            ->where('student_id', $student->id)
            ->latest()
            ->first();

        return view('student.profile', compact('student', 'enrollment'));
    }

    /**
     * Show the student attendance
     */
    public function attendance()
    {
        $student = $this->currentStudent();

        $enrollment = Enrollment::where('student_id', $student->id)->latest()->first();

        $records = collect();
        $presentDays = $absentDays = $lateDays = 0;

        if ($enrollment) {
            $records = StudentAttendance::where('enrollment_id', $enrollment->id)
                ->latest('date')
                ->paginate(30);

            $presentDays = StudentAttendance::where('enrollment_id', $enrollment->id)->where('status', 'present')->count();
            $absentDays = StudentAttendance::where('enrollment_id', $enrollment->id)->where('status', 'absent')->count();
            $lateDays = StudentAttendance::where('enrollment_id', $enrollment->id)->where('status', 'late')->count();
        }

        return view('student.attendance', compact('enrollment', 'records', 'presentDays', 'absentDays', 'lateDays'));
    }

    /**
     * Show the student results
     */
    public function results()
    {
        $student = $this->currentStudent();

        $results = Result::with(['examSubject.subject', 'examSubject.exam'])
            ->where('student_id', $student->id)
            ->latest()
            ->get()
            ->groupBy(fn ($result) => $result->examSubject?->exam?->exam_name ?? 'Other');

        return view('student.results', compact('results'));
    }

    /**
     * Show the student fees
     */
    public function fees()
    {
        $student = $this->currentStudent();

        $fees = $student->fees()->latest('due_date')->paginate(15);

        $totalFees = $student->fees()->sum('amount');
        $paidFees = $student->fees()->where('paid_status', 'paid')->sum('amount');
        $dueFees = $student->fees()->whereIn('paid_status', ['unpaid', 'partial'])->sum('amount');

        return view('student.fees', compact('fees', 'totalFees', 'paidFees', 'dueFees'));
    }

    /**
     * Show the student notices
     */
    public function notices()
    {
        $student = $this->currentStudent();

        $notices = Notice::where('school_id', $student->school_id)
            ->latest('posted_date')
            ->paginate(15);

        return view('student.notices', compact('notices'));
    }

    /**
     * Show the student timetable
     */
    public function timetable()
    {
        $student = $this->currentStudent();

        $enrollment = Enrollment::with(['section.schoolClass'])
            ->where('student_id', $student->id)
            ->latest()
            ->first();

        return view('student.timetable', compact('enrollment'));
    }
}
