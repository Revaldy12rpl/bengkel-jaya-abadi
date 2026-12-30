<?php

namespace App\Providers;

use App\Models\User;
use App\Models\WorkOrder;
use App\Policies\WorkOrderPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        WorkOrder::class => WorkOrderPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gate sesuai matriks hak akses 3.2 dan penerapan 3.3
        Gate::define('manage-wo', fn (User $user) => $user->role === User::ROLE_KASIR);
        Gate::define('work-on-wo', fn (User $user) => $user->role === User::ROLE_MEKANIK);
        Gate::define('manage-master', fn (User $user) => $user->role === User::ROLE_KEPALA_BENGKEL);
        Gate::define('view-report', fn (User $user) => $user->role === User::ROLE_KEPALA_BENGKEL);

        Gate::define('manage-customer-vehicle', fn (User $user) => $user->role === User::ROLE_KASIR);
        Gate::define('view-customer-vehicle', fn (User $user) => in_array($user->role, [
            User::ROLE_KASIR,
            User::ROLE_KEPALA_BENGKEL,
        ], true));
        Gate::define('view-wo', fn (User $user) => in_array($user->role, [
            User::ROLE_KASIR,
            User::ROLE_KEPALA_BENGKEL,
        ], true));
        Gate::define('assign-mechanic', fn (User $user) => in_array($user->role, [
            User::ROLE_KASIR,
            User::ROLE_KEPALA_BENGKEL,
        ], true));
    }
}
