<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\DashboardRepositoryInterface;
use Auth;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function dashboard()
    {

        return User::select('id', 'name')->find(Auth::id());
    }
}
