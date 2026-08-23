<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Notice;
use App\Models\Result;
use App\Models\StudentAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;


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
        $user = auth('student')->user();
        $student = $user->student()->with([
        'user',
        'school'
        ])->first();
        $enrollment = Enrollment::with(['academicYear','section.schoolclass'])->where('student_id',$student->id)->latest()->first();

        return view('student.profile',['student'=>$student,'enrollment'=>$enrollment]);
    }

  public function updateProfilePhoto(Request $request)
{
    $user = auth('student')->user();

    $request->validate([
        'profile_photo' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    if ($request->hasFile('profile_photo')) {

        // Delete old photo
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Store new photo
        $path = $request->file('profile_photo')
            ->store('profile-photos', 'public');

        $user->update([
            'profile_photo' => $path,
        ]);
    }

    return back()->with('success', 'Profile photo updated successfully.');
}

// update student password
public function updatePassword(Request $request)
    {
        $user = auth('student')->user();

        $request->validate([
            'current_password' => ['required', 'current_password:student'],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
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
        $student = Auth::user()->student; // Assuming student is related to user

        $fees = Fee::where('student_id', $student->id)
            ->orderBy('due_date', 'asc')
            ->paginate(10);

        $totalFees = Fee::where('student_id', $student->id)->sum('amount');
        $paidFees = Fee::where('student_id', $student->id)
            ->where('paid_status', 'paid')
            ->sum('amount');
        $dueFees = $totalFees - $paidFees;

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

    /**
     * Show the student's subjects
     */
    public function subjects()
    {
        $student = $this->currentStudent();

        $enrollment = Enrollment::with(['section.schoolClass.subjects', 'section.schoolClass.classTeacher.user'])
            ->where('student_id', $student->id)
            ->latest()
            ->first();

        $subjects = collect();

        if ($enrollment && $enrollment->section && $enrollment->section->schoolClass) {
            $subjects = $enrollment->section->schoolClass->subjects;
        }

        return view('student.subjects', compact('enrollment', 'subjects'));
    }
}

