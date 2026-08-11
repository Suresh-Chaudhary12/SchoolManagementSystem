<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExamSubject;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        $teacher = Auth::user()->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        $examSubjects = ExamSubject::with(['exam.section.schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->sortByDesc(fn ($es) => $es->exam?->start_date);

        return view('teacher.exams.index', compact('examSubjects'));
    }
}
