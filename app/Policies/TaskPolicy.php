<?php

namespace App\Policies;

use App\Models\task;
use App\Models\User;

class TaskPolicy
{
    public function update(User $user, task $task): bool
    {
        return $user->id === $task->user_id;
    }

    public function delete(User $user, task $task): bool
    {
        return $user->id === $task->user_id;
    }
}
