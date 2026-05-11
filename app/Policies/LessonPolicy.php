<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    public function update(User $user, Lesson $lesson): bool
    {
        // Teachers can only edit their own lessons; admins can edit any.
        return $user->isAdmin() || ($user->isTeacher() && (int) $lesson->created_by === (int) $user->id);
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin() || ($user->isTeacher() && (int) $lesson->created_by === (int) $user->id);
    }
}

