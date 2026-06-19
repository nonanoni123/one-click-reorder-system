<?php

namespace App\Providers;

use App\Contracts\ReorderServiceInterface;
use App\Models\User;
use App\Services\WhatsAppReorderService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReorderServiceInterface::class, WhatsAppReorderService::class);
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::useBootstrapFive();

        Gate::define('view-reports', fn (User $user) => $user->role === 'owner');

        Gate::define('manage-users', fn (User $user) => $user->role === 'owner');

        Gate::define('manage-inventory', fn (User $user) => in_array($user->role, ['owner', 'admin']));

        // record-sales: owner, admin, and sales staff can record and view sales history
        Gate::define('record-sales', fn (User $user) => in_array($user->role, ['owner', 'admin', 'sales']));

        // view-dashboard: all authenticated roles except sales staff (who only handles transactions)
        Gate::define('view-dashboard', fn (User $user) => in_array($user->role, ['owner', 'admin', 'warehouse', 'sales']));
    }
}
