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

       $exams = ExamSubject::with([
            'exam',
            'subject',
            'exam.section.schoolClass',
        ])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->groupBy('exam_id');
        return view('teacher.exams.index', compact('exams'));
    }

    public function show($exam)
    {
        $teacher = Auth::user()->teacher;

        abort_unless(
            $teacher,
            403,
            'No teacher profile linked to this account.'
        );

        $examSubjects = ExamSubject::with([
            'exam',
            'subject',
            'exam.section.schoolClass',
        ])
            ->where('teacher_id', $teacher->id)
            ->where('exam_id', $exam)
            ->get()
            ->sortBy('exam_date');

        abort_if(
            $examSubjects->isEmpty(),
            404
        );

        $examData = $examSubjects->first()->exam;

        return view(
            'teacher.exams.show',
            compact('examSubjects', 'examData')
        );
    }
}
