<?php

namespace Modules\Course\Policies;

use Modules\Course\Models\CourseSession;
use Modules\User\Models\User;
use Illuminate\Auth\Access\Response;

class CourseSessionPolicy
{
    
  public function view(User $user, CourseSession $courseSession): bool
    {
    if ($user->isAdmin()) {
        return true;
    }

    $course = $courseSession->chapter->course;

    if ($user->isTeacher() && $course->teacher->user_id === $user->id) {
        return true;
    }

    return $course->enrollments()->where('user_id', $user->id)->exists();
    }
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    public function update(User $user, CourseSession $courseSession): bool
    {
        $course = $courseSession->chapter->course;
        return $user->isAdmin() || $course->teacher->user_id === $user->id;
    }

    public function delete(User $user, CourseSession $courseSession): bool
    {
        $course = $courseSession->chapter->course;
        return $user->isAdmin() || $course->teacher->user_id === $user->id;
    }
}
