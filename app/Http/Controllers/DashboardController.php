<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function studentCourses()
    {
        $user = Auth::user();

        $courses = $user->enrolledCourses()
            ->with('teacher.user:id,name')
            ->latest()
            ->paginate(config('edu.course.per_page'));

        return response()->json($courses);
    }

    public function teacherCourses()
    {
        $user = Auth::user();

        $courses = $user->courses()
            ->latest()
            ->paginate(config('edu.course.per_page'));

        return response()->json($courses);
    }

    public function teacherStudents()
    {
        $user = Auth::user();

        $courses = $user->courses()
            ->with(['students:id,name,email'])
            ->paginate(config('edu.session.students_per_page'));

        return response()->json($courses);
    }
}
