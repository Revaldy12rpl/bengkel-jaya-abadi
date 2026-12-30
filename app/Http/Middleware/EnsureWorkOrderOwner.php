<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkOrderOwner
{
    /**
     * Mekanik hanya boleh mengakses Work Order yang ditangani akunnya (WorkOrderPolicy::workOn).
     * Role lain dilewatkan karena pembatasan role dilakukan oleh middleware role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === User::ROLE_MEKANIK) {
            $workOrder = $request->route('id')
                ? WorkOrder::findOrFail($request->route('id'))
                : WorkOrderPart::findOrFail($request->route('partId'))->workOrder;

            Gate::forUser($user)->authorize('workOn', $workOrder);
        }

        return $next($request);
    }
}
