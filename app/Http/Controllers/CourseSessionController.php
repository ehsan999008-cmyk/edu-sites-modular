<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Chapter;
use App\Models\CourseSession;
use Illuminate\Http\Request;

class CourseSessionController extends Controller
{
    public function index(Chapter $chapter)
    {
        $sessions = $chapter->sessions()->orderBy('order')->get();

        return response()->json($sessions);
    }

    public function show(CourseSession $courseSession)
    {
        $this->authorize('view', $courseSession);

        return response()->json($courseSession->load('attachments'));
    }

    public function store(Request $request, Chapter $chapter)
    {
        $this->authorize('create', CourseSession::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'order' => 'required|integer',
            'file' => 'nullable|file|mimes:' . config('edu.session.attachment_mimes') . '|max:' . config('edu.session.attachment_max_kb'),
            'type' => 'required_with:file|string|in:video,pdf',
        ]);

        $courseSession = CourseSession::create([
            'chapter_id' => $chapter->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'order' => $validated['order'],
        ]);

        if ($request->hasFile('file')) {
            $this->attachFile($request, $courseSession, $validated['type']);
        }

        return response()->json($courseSession->load('attachments'), 201);
    }

    public function update(Request $request, CourseSession $courseSession)
    {
        $this->authorize('update', $courseSession);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'order' => 'sometimes|integer',
            'file' => 'nullable|file|mimes:' . config('edu.session.attachment_mimes') . '|max:' . config('edu.session.attachment_max_kb'),
            'type' => 'required_with:file|string|in:video,pdf',
        ]);

        $courseSession->update([
            'title' => $validated['title'] ?? $courseSession->title,
            'description' => $validated['description'] ?? $courseSession->description,
            'order' => $validated['order'] ?? $courseSession->order,
        ]);

        if ($request->hasFile('file')) {
            $this->attachFile($request, $courseSession, $validated['type']);
        }

        return response()->json($courseSession->load('attachments'));
    }

    public function destroy(CourseSession $courseSession)
    {
        $this->authorize('delete', $courseSession);

        $courseSession->delete();

        return response()->json(['message' => 'جلسه با موفقیت حذف شد']);
    }

    private function attachFile(Request $request, CourseSession $courseSession, string $type): Attachment
    {
        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        return Attachment::create([
            'session_id' => $courseSession->id,
            'file_path' => $path,
            'type' => $type,
            'extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
