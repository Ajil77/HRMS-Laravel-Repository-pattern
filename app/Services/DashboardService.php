<?php

namespace App\Services;

use App\Repositories\Contracts\DashboardRepositoryInterface;
use Illuminate\Support\Facades\Gate;

class DashboardService
{
    /**
     * Create a new class instance.
     */
    protected $dashboardRepo;

    public function __construct(DashboardRepositoryInterface $dashboardRepo)
    {
        //
        $this->dashboardRepo = $dashboardRepo;
    }

    // for role based logins
    public function getDashboardData($user)
    {
        if (! $user) {
            return ['status' => 'unauthorized', 'message' => 'Please log in first.'];
        }

        // Check Admin Gate
        if (Gate::forUser($user)->allows('accessAdminDashboard')) {
            return [
                'status' => 'success',
                'view' => 'dashboards.admin-dashboard',
                'user' => $user,
            ];
        }

        // Check Employee Gate
        if (Gate::forUser($user)->allows('accessEmployeeDashboard')) {
            return [
                'status' => 'success',
                'view' => 'dashboards.employee-dashboard',
                'user' => $user,
            ];
        }
        if (Gate::forUser($user)->allows('accessHRDashboard')) {
            return [
                'status' => 'success',
                'view' => 'dashboards.hr-dashboard',
                'user' => $user,
            ];
        }
        if (Gate::forUser($user)->allows('accessClientDashboard')) {
            return [
                'status' => 'success',
                'view' => 'dashboards.client-dashboard',
                'user' => $user,
            ];
        }

        if (Gate::forUser($user)->allows('accessCeoDashboard')) {
            return [
                'status' => 'success',
                'view' => 'dashboards.ceo-dashboard',
                'user' => $user,
            ];
        }

        return ['status' => 'forbidden', 'message' => 'No access role assigned to this account.'];

    }
}
