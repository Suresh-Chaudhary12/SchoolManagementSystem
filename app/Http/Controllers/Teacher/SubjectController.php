<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherAssignment;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index()
    {
        $teacher = Auth::user()->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        $assignments = TeacherAssignment::with(['subject', 'section.schoolClass', 'academicYear'])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->groupBy(fn ($a) => $a->subject?->id);

        return view('teacher.subjects.index', compact('assignments'));
    }
}
