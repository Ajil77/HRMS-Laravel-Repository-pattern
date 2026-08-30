<?php

namespace App\Http\Controllers;

use App\Services\AttendanceService;
use Illuminate\Support\Facades\Gate;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    // public function checkin()
    // {
    //     $this->attendanceService->checkInUser(auth()->id());

    //     return response()->json(['success' => true]);
    // }

    // public function checkout()
    // {
    //     $this->attendanceService->checkOutUser(auth()->id());

    //     return response()->json(['success' => true]);
    // }

    public function index()
    {

        $dashboardData = $this->attendanceService->getAttendanceDashboardData(auth()->id());
        $firstData = $dashboardData['firstData'];
        $punch_check = $dashboardData['punch_check'];
        $employees = $dashboardData['employees'];
        $production_time = $dashboardData['production_time'];
        $datas = $dashboardData['datas'];

        return view('Hrm.attendance-managment', compact('firstData', 'punch_check', 'employees', 'production_time', 'datas'));
    }

    public function adminAttendance()
    {

        Gate::authorize('view-attendance-admin');
        $totalDatas = $this->attendanceService->getAttendanceBasedRole(auth()->user());

        $datas = $totalDatas['datas'];
        $presentData = $totalDatas['presentData'];
        $absentdata = $totalDatas['absentdata'];

        return view('Hrm.attendance-admin', compact('datas', 'presentData', 'absentdata'));
    }
}
