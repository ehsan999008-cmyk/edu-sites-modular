<?php

namespace Modules\Files\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Files\Models\Attachment;

class AttachmentController extends Controller
{
    public function show(Attachment $attachment)
    {
        $this->authorize('view', $attachment);

        return response()->json($attachment);
    }

    public function destroy(Attachment $attachment)
    {
        $this->authorize('delete', $attachment);

        $attachment->delete();

        return response()->json(['message' => 'فایل با موفقیت حذف شد']);
    }
}
