<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role->canManageStudents();
    }

    public function view(User $user, Student $student): bool
    {
        if ($user->role->canManageStudents()) {
            return true;
        }

        return $student->user_id !== null && $student->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role->canManageStudents();
    }

    public function update(User $user, Student $student): bool
    {
        return $student->exists && $user->role->canManageStudents();
    }

    public function delete(User $user, Student $student): bool
    {
        return $student->exists && $user->hasRole(UserRole::Admin);
    }

    public function restore(User $user, Student $student): bool
    {
        return $student->exists && $user->hasRole(UserRole::Admin);
    }

    public function forceDelete(User $user, Student $student): bool
    {
        return $student->exists && $user->hasRole(UserRole::Admin);
    }
}
