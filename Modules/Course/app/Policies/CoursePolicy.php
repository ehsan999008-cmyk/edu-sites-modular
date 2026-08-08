<?php

namespace Modules\Course\Policies;

use Modules\Course\Models\Course;
use Modules\User\Models\User;
use Illuminate\Auth\Access\Response;

class CoursePolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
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
