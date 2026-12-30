<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Models\WorkOrder;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkOrderStatusAccess
{
    /**
     * Route status WO melayani dua transisi berbeda tanpa mengubah controller WO:
     * - kasir: Menunggu -> Batal (5.2)
     * - mekanik: Dikerjakan / Selesai pada WO miliknya (3.2 + WorkOrderPolicy)
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $status = $request->input('status');

        if ($user && $user->role === User::ROLE_KASIR) {
            if ($status !== WorkOrder::STATUS_CANCELLED) {
                abort(403, 'Akses ditolak: kasir hanya dapat membatalkan Work Order.');
            }

            return $next($request);
        }

        if ($user && $user->role === User::ROLE_MEKANIK) {
            if (! in_array($status, [WorkOrder::STATUS_IN_PROGRESS, WorkOrder::STATUS_COMPLETED], true)) {
                abort(403, 'Akses ditolak: mekanik hanya dapat mengubah status menjadi Dikerjakan atau Selesai.');
            }

            $workOrder = WorkOrder::findOrFail($request->route('id'));
            Gate::forUser($user)->authorize('workOn', $workOrder);

            return $next($request);
        }

        abort(403, 'Akses ditolak: Anda tidak memiliki hak mengubah status Work Order.');
    }
}
