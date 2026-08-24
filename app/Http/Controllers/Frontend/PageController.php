<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the home page
     */
    public function home()
    {
        $data = [
            // Basic Stats
            'totalSchools' => School::count(),
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'totalUsers' => User::count(),

            // Featured Schools (limit to 6)
            'featuredSchools' => School::with(['students', 'teachers', 'schoolClasses'])
                ->where('status', true)
                ->latest()
                ->limit(6)
                ->get(),
        ];

        return view('frontend.home', $data);
    }

    /**
     * Show the about page
     */
    public function about()
    {
        return view('frontend.about');
    }

    /**
     * Show all schools
     */
    public function schools(Request $request)
    {
        $query = School::where('status', true)
            ->withCount([
                'students',
                'teachers',
                'schoolClasses',
            ]);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        $schools = $query->latest()->paginate(12);

        return view('frontend.school.index', compact('schools'));
    }

    /**
     * Show a single school
     */
    public function schoolDetail($id)
    {
        $school = School::with([
            'schoolClasses',
            'sections',
            'teachers',
            'students',
        ])->findOrFail($id);

        if (!$school->status) {
            return redirect()
                ->route('frontend.schools')
                ->with('error', 'This school is currently not available.');
        }

        return view('frontend.school.detail', compact('school'));
    }

    public function feature(){
        return view('frontend.feature');
    }
    public function contact(){
        return view('frontend.contact');
    }
}
