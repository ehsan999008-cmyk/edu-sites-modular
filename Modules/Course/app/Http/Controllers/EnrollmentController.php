<?php

namespace Modules\Course\Http\Controllers;

use App\Http\Controllers\Controller;

use Modules\Course\Models\Course;
use Modules\Course\Models\Enrollment;
use Modules\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function enroll(Course $course)
    {
        $existing = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'شما قبلاً در این دوره ثبت‌نام کرده‌اید'], 422);
        }

        $enrollment = Enrollment::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
        ]);

        return response()->json($enrollment, 201);
    }

    public function grantAccess(Request $request, Course $course)
    {
        $this->authorize('grantAccess', [Enrollment::class, $course]);

        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $student = User::where('email', $validated['email'])->first();

        if (!$student) {
            return response()->json(['message' => 'کاربری با این ایمیل یافت نشد'], 404);
        }

        if (!$student->isStudent()) {
            return response()->json(['message' => 'این کاربر دانشجو نیست'], 422);
        }

        $existing = Enrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'این دانشجو قبلاً به این دوره دسترسی دارد'], 422);
        }

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        return response()->json($enrollment, 201);
    }
}