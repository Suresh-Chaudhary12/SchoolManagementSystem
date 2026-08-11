<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Notice;
use App\Models\TeacherAssignment;

class TeacherController extends Controller
{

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
     * Fees for students in this teacher's school (read-only overview).
     */
    public function fees()
    {
        $teacher = auth()->user()->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        $fees = Fee::with('student.user')
            ->where('school_id', $teacher->school_id)
            ->latest('due_date')
            ->paginate(15);

        return view('teacher.fees.index', compact('fees'));
    }

    /**
     * Notices for this teacher's school.
     */
    public function notices()
    {
        $teacher = auth()->user()->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        $notices = Notice::where('school_id', $teacher->school_id)
            ->latest('posted_date')
            ->paginate(15);

        return view('teacher.notices.index', compact('notices'));
    }
}
