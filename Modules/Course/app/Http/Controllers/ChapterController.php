<?php

namespace Modules\Course\Http\Controllers;

use App\Http\Controllers\Controller;

use Modules\Course\Models\Chapter;
use Modules\Course\Models\Course;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    public function index(Course $course)
    {
        $chapters = $course->chapters()->orderBy('order')->get();

        return response()->json($chapters);
    }

    public function show(Chapter $chapter)
    {
        return response()->json($chapter);
    }

    public function store(Request $request, Course $course)
    {
        $this->authorize('create', Chapter::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'required|integer',
        ]);

        $validated['course_id'] = $course->id;

        $chapter = Chapter::create($validated);

        return response()->json($chapter, 201);
    }

    public function update(Request $request, Chapter $chapter)
    {
        $this->authorize('update', $chapter);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'order' => 'sometimes|integer',
        ]);

        $chapter->update($validated);

        return response()->json($chapter);
    }

    public function destroy(Chapter $chapter)
    {
        $this->authorize('delete', $chapter);

        $chapter->delete();

        return response()->json(['message' => 'فصل با موفقیت حذف شد']);
    }
}
