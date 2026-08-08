<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function studentCourses()
    {
        $user = Auth::user();

        $courses = $user->enrolledCourses;

        return response()->json($courses);
    }

    public function teacherCourses()
    {
        $user = Auth::user();

        $courses = $user->courses;

        return response()->json($courses);
    }

    public function teacherStudents()
    {
        $user = Auth::user();

        $courses = $user->courses()->with('students')->get();

        return response()->json($courses);
    }
}
