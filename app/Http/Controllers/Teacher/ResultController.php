<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\ExamSubject;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    /**
     * List all exam-subject assignments for the logged-in teacher,
     * and (if one is selected) show the mark-entry table for it.
     */
    public function index(Request $request)
    {
        $teacher = Auth::user()->teacher;

        abort_unless($teacher, 403, 'No teacher profile linked to this account.');

        $examSubjects = ExamSubject::with(['exam.section.schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        $selectedExamSubject = null;
        $students = collect();

        if ($request->filled('exam_subject_id')) {

            $selectedExamSubject = ExamSubject::with([
                'exam.section.schoolClass',
                'subject'
            ])
                ->where('teacher_id', $teacher->id)
                ->findOrFail($request->integer('exam_subject_id'));

            /*
             * Result entry is allowed only on/after the exam date.
             */
            if (
                $selectedExamSubject->exam_date &&
                now()->startOfDay()->lt($selectedExamSubject->exam_date)
            ) {
                return redirect()
                    ->route('teacher.exams.index')
                    ->with(
                        'error',
                        'Results can only be entered on or after the exam date.'
                    );
            }

            $students = Enrollment::with(['student.user'])
                ->where('section_id', $selectedExamSubject->exam->section_id)
                ->where('status', 'active')
                ->orderBy('roll_no')
                ->get()
                ->map(function ($enrollment) use ($selectedExamSubject) {

                    $existing = Result::where('exam_subject_id', $selectedExamSubject->id)
                        ->where('student_id', $enrollment->student_id)
                        ->first();

                    return (object) [
                        'enrollment' => $enrollment,
                        'result' => $existing,
                    ];
                });
        }

        return view(
            'teacher.results.index',
            compact(
                'examSubjects',
                'selectedExamSubject',
                'students'
            )
        );
    }


    /**
     * Save/update marks for every student in the selected exam subject.
     */
    public function store(Request $request, ExamSubject $examSubject)
    {
        $teacher = Auth::user()->teacher;

        abort_unless(
            $teacher && $examSubject->teacher_id === $teacher->id,
            403
        );

        /*
         * Prevent result submission before exam date.
         */
        if (
            $examSubject->exam_date &&
            now()->startOfDay()->lt($examSubject->exam_date)
        ) {
            return redirect()
                ->route('teacher.exams.index')
                ->with(
                    'error',
                    'Results can only be entered on or after the exam date.'
                );
        }

        $validated = $request->validate([
            'results' => ['required', 'array'],

            'results.*.student_id' => [
                'required',
                'integer',
                'exists:students,id'
            ],

            'results.*.mark_obtained' => [
                'nullable',
                'numeric',
                'min:0',
                'max:' . $examSubject->full_marks
            ],

            'results.*.grade' => [
                'nullable',
                'string',
                'max:5'
            ],

            'results.*.remarks' => [
                'nullable',
                'string',
                'max:255'
            ],
        ]);

        DB::transaction(function () use ($validated, $examSubject) {

            foreach ($validated['results'] as $row) {

                if (is_null($row['mark_obtained'] ?? null)) {
                    continue;
                }

                Result::updateOrCreate(
                    [
                        'exam_subject_id' => $examSubject->id,
                        'student_id' => $row['student_id'],
                    ],
                    [
                        'mark_obtained' => $row['mark_obtained'],
                        'grade' => $row['grade'] ?? null,
                        'remarks' => $row['remarks'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('teacher.results.index', [
                'exam_subject_id' => $examSubject->id
            ])
            ->with('success', 'Results saved successfully.');
    }
}
