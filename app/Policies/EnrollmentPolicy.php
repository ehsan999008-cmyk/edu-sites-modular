<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Illuminate\Auth\Access\Response;

class EnrollmentPolicy
{
public function grantAccess(User $user, Course $course): bool
{
    return $course->teacher->user_id === $user->id;
}
}
