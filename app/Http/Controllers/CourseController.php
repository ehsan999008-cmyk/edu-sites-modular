<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{

    public function index(Request $request)
    {
        $query = Course::query()->with('teacher.user:id,name')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        $courses = $query->paginate(config('edu.course.per_page'));

        return response()->json($courses);
    }

    public function show(Course $course)
    {
        $course->load('teacher.user:id,name', 'chapters');

        return response()->json($course);
    }

    public function tree(Course $course)
    {
        $course->load(['chapters' => function ($query) {
            $query->orderBy('order')->select('id', 'course_id', 'title', 'order')
                ->with(['sessions' => function ($query) {
                    $query->orderBy('order')->select('id', 'chapter_id', 'title', 'order')
                        ->with('attachments:id,session_id,type,extension,mime_type,size');
                }]);
        }]);

        return response()->json($course);
    }

    public function fullTree(Course $course)
    {
        $this->authorize('viewFullContent', $course);

        $course->load(['chapters' => function ($query) {
            $query->orderBy('order')
                ->with(['sessions' => function ($query) {
                    $query->orderBy('order')->with('attachments');
                }]);
        }]);

        return response()->json($course);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cover_image' => 'required|image|mimes:' . config('edu.course.cover_image_mimes') . '|max:' . config('edu.course.cover_image_max_kb'),
        ]);

        $user = Auth::user();

        if ($user->isTeacher()) {

            $teacher = $user->teacherProfile;

            if (!$teacher) {
                return response()->json(['message' => 'پروفایل مدرس برای این حساب یافت نشد'], 422);
            }

            $teacherId = $teacher->id;
        } else {

            $request->validate(['teacher_id' => 'required|exists:teachers,id']);
            $teacherId = $request->input('teacher_id');
        }

        $path = $request->file('cover_image')->store('covers', 'public');
        $validated['cover_image'] = $path;
        $validated['teacher_id'] = $teacherId;

        $course = Course::create($validated);

        return response()->json($course, 201);
    }

    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'cover_image' => 'sometimes|image|mimes:' . config('edu.course.cover_image_mimes') . '|max:' . config('edu.course.cover_image_max_kb'),
        ]);

        if ($request->hasFile('cover_image')) {

            if ($course->cover_image) {
                Storage::disk('public')->delete($course->cover_image);
            }

            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        $course->update($validated);

        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        if ($course->cover_image) {
            Storage::disk('public')->delete($course->cover_image);
        }

        $course->delete();

        return response()->json(['message' => 'دوره با موفقیت حذف شد']);
    }
}
