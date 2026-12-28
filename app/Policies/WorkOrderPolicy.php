<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Auth\Access\HandlesAuthorization;

class WorkOrderPolicy
{
    use HandlesAuthorization;

    public function workOn(User $user, WorkOrder $workOrder): bool
    {
        return $user->role === 'mekanik'
            && $workOrder->mechanic
            && $workOrder->mechanic->user_id === $user->id;
    }
}