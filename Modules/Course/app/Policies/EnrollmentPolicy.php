<?php

namespace Modules\Course\Policies;

use Modules\Course\Models\Enrollment;
use Modules\User\Models\User;
use Modules\Course\Models\Course;
use Illuminate\Auth\Access\Response;

class EnrollmentPolicy
{
public function grantAccess(User $user, Course $course): bool
{
    return $course->teacher->user_id === $user->id;
}
}
