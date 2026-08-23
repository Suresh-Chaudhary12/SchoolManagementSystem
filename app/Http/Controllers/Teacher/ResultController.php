<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\Result;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    /**
     * Display results page.
     */
    public function index(Request $request)
    {
        $user = Auth::guard('teacher')->user();

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Teacher profile not found.');
        }

        $schoolId = $teacher->school_id;


        /*
        |--------------------------------------------------------------------------
        | STEP 1: Get only exams that have subjects assigned to this teacher
        |--------------------------------------------------------------------------
        */

        $exams = Exam::query()
            ->where('school_id', $schoolId)
            ->whereHas('examSubjects', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->with('section.schoolClass')
            ->orderBy('id', 'desc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | STEP 2: Selected Exam
        |--------------------------------------------------------------------------
        */

        $selectedExam = null;

        if ($request->filled('exam_id')) {

            $selectedExam = Exam::query()
                ->where('id', $request->exam_id)
                ->where('school_id', $schoolId)
                ->whereHas('examSubjects', function ($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id);
                })
                ->firstOrFail();
        }


        /*
        |--------------------------------------------------------------------------
        | STEP 3: Get subjects only for selected exam
        |--------------------------------------------------------------------------
        */

        $examSubjects = collect();

        if ($selectedExam) {

            $examSubjects = ExamSubject::query()
                ->with([
                    'subject',
                    'exam.section.schoolClass'
                ])
                ->where('exam_id', $selectedExam->id)
                ->where('school_id', $schoolId)
                ->where('teacher_id', $teacher->id)
                ->orderBy('id')
                ->get();
        }


        /*
        |--------------------------------------------------------------------------
        | STEP 4: Selected Subject
        |--------------------------------------------------------------------------
        */

        $selectedExamSubject = null;

        $students = collect();

        if (
            $request->filled('exam_id') &&
            $request->filled('exam_subject_id')
        ) {

            $selectedExamSubject = ExamSubject::query()
                ->with([
                    'exam.section.schoolClass',
                    'subject'
                ])
                ->where('id', $request->exam_subject_id)
                ->where('exam_id', $request->exam_id)
                ->where('school_id', $schoolId)
                ->where('teacher_id', $teacher->id)
                ->firstOrFail();


            /*
            |--------------------------------------------------------------------------
            | Get students from selected exam section
            |--------------------------------------------------------------------------
            */

            $students = Enrollment::query()
                ->with([
                    'student.user'
                ])
                ->where('school_id', $schoolId)
                ->where(
                    'section_id',
                    $selectedExamSubject->exam->section_id
                )
                ->orderBy('roll_no')
                ->get();


            /*
            |--------------------------------------------------------------------------
            | Attach existing result to every student
            |--------------------------------------------------------------------------
            */

            foreach ($students as $student) {

                $student->result = Result::query()
                    ->where(
                        'exam_subject_id',
                        $selectedExamSubject->id
                    )
                    ->where(
                        'student_id',
                        $student->student_id
                    )
                    ->first();
            }
        }


        return view(
            'teacher.results.index',
            compact(
                'exams',
                'selectedExam',
                'examSubjects',
                'selectedExamSubject',
                'students'
            )
        );
    }


    /**
     * Store or update results.
     */
    public function store(
        Request $request,
        ExamSubject $examSubject
    ) {
        $user = Auth::guard('teacher')->user();

        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Teacher profile not found.');
        }


        /*
        |--------------------------------------------------------------------------
        | Security check
        |--------------------------------------------------------------------------
        */

        if (
            $examSubject->school_id != $teacher->school_id ||
            $examSubject->teacher_id != $teacher->id
        ) {
            abort(403, 'You are not authorized to enter these results.');
        }


        /*
        |--------------------------------------------------------------------------
        | Validate request
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'results' => ['required', 'array'],

            'results.*.student_id' => [
                'required',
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


        /*
        |--------------------------------------------------------------------------
        | Save Results
        |--------------------------------------------------------------------------
        */

        foreach ($validated['results'] as $row) {

            /*
            |--------------------------------------------------------------------------
            | Skip student if mark is empty
            |--------------------------------------------------------------------------
            */

            if (
                !isset($row['mark_obtained']) ||
                $row['mark_obtained'] === null ||
                $row['mark_obtained'] === ''
            ) {
                continue;
            }


            Result::updateOrCreate(

                /*
                |--------------------------------------------------------------------------
                | Find existing result
                |--------------------------------------------------------------------------
                */

                [
                    'exam_subject_id' => $examSubject->id,

                    'student_id' => $row['student_id'],
                ],


                /*
                |--------------------------------------------------------------------------
                | Create / Update values
                |--------------------------------------------------------------------------
                */

                [
                    'school_id' => $examSubject->school_id,

                    'mark_obtained' => $row['mark_obtained'],

                    'grade' => $row['grade'] ?? null,

                    'remarks' => $row['remarks'] ?? null,
                ]
            );
        }


        return redirect()
            ->route(
                'teacher.results.index',
                [
                    'exam_id' => $examSubject->exam_id,

                    'exam_subject_id' => $examSubject->id,
                ]
            )
            ->with(
                'success',
                'Results saved successfully.'
            );
    }
}
