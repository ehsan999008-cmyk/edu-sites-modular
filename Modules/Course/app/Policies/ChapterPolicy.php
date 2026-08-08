<?php

namespace Modules\Course\Policies;

use Modules\Course\Models\Chapter;
use Modules\User\Models\User;
use Illuminate\Auth\Access\Response;

class ChapterPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    public function update(User $user, Chapter $chapter): bool
    {
        return $user->isAdmin() || $chapter->course->teacher->user_id === $user->id;
    }

    public function delete(User $user, Chapter $chapter): bool
    {
        return $user->isAdmin() || $chapter->course->teacher->user_id === $user->id;
    }
}
