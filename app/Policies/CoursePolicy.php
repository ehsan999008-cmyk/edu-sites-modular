<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CoursePolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    public function viewFullContent(User $user, Course $course): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isTeacher() && $course->teacher->user_id === $user->id) {
            return true;
        }

        return $course->enrollments()->where('user_id', $user->id)->exists();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->teacher->user_id === $user->id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->teacher->user_id === $user->id;
    }

}
