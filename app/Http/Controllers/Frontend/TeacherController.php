<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Notice;
use App\Models\TeacherAssignment;

class TeacherController extends Controller
{
    /**
     * Show the teacher dashboard
     */
    public function dashboard()
    {
        $teacher = auth()->user()->teacher()->with(['user', 'school'])->first();

        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        // Subjects/Classes assigned to this teacher
        $assignments = TeacherAssignment::with(['subject', 'section.schoolClass', 'academicYear'])
            ->where('teacher_id', $teacher->id)
            ->get();

        // Upcoming exams for this teacher's school
        $upcomingExams = Exam::with('examSubjects.subject')
            ->where('school_id', $teacher->school_id)
            ->whereDate('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();

        // Latest notices
        $notices = Notice::latest()->take(5)->get();

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'assignments' => $assignments,
            'totalClasses' => $assignments->pluck('section_id')->unique()->count(),
            'totalSubjects' => $assignments->pluck('subject_id')->unique()->count(),
            'upcomingExams' => $upcomingExams,
            'notices' => $notices,
        ]);
    }

    /**
     * Show the teacher profile
     */
    public function profile()
    {
        return view('teacher.profile');
    }
}