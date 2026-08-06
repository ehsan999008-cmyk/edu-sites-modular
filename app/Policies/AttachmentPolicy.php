<?php

namespace App\Policies;

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AttachmentPolicy
{
    public function view(User $user, Attachment $attachment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $course = $attachment->session->chapter->course;

        if ($user->isTeacher() && $course->teacher->user_id === $user->id) {
            return true;
        }

        return $course->enrollments()->where('user_id', $user->id)->exists();
    }
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    public function update(User $user, Attachment $attachment): bool
    {
        $course = $attachment->session->chapter->course;
        return $user->isAdmin() || $course->teacher->user_id === $user->id;
    }

    public function delete(User $user, Attachment $attachment): bool
    {
        $course = $attachment->session->chapter->course;
        return $user->isAdmin() || $course->teacher->user_id === $user->id;
    }
}
