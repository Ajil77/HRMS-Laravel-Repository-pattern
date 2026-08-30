<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Auth;

class DashboardController extends Controller
{
    //
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $result = $this->dashboardService->getDashboardData(Auth::user());

        if ($result['status'] === 'unauthorized') {
            return redirect()->route('login')->with('error', $result['message']);
        }

        if ($result['status'] === 'forbidden') {
            abort(403, $result['message']);
        }

        return view($result['view'], ['user' => $result['user']]);

    }
}
