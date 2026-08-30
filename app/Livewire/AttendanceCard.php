<?php

namespace App\Livewire;

use App\Services\AttendanceService;
use Livewire\Component;

class AttendanceCard extends Component
{
    // Store only safe primitives as public properties
    public string $productionTime = '00:00';

    public ?string $punchInTime = null;

    public bool $isPunchedIn = false;

    /**
     * Initializes state properties on component instantiation.
     */
    public function mount(AttendanceService $attendanceService)
    {
        $this->refreshDashboardData($attendanceService);
    }

    /**
     * Helper to load data profiles from service layers.
     */
    protected function refreshDashboardData(AttendanceService $attendanceService)
    {
        $userId = auth()->id();
        $dashboardData = $attendanceService->getAttendanceDashboardData($userId);

        $this->productionTime = $dashboardData['production_time'] ?? '00:00';

        $firstData = $dashboardData['firstData'] ?? null;
        $this->punchInTime = $firstData ? $firstData->punch_in : null;

        $this->isPunchedIn = (bool) ($dashboardData['punch_check'] ?? false);
    }

    public function punchIn(AttendanceService $attendanceService)
    {
        try {
            $attendanceService->checkInUser(auth()->id());
            $this->refreshDashboardData($attendanceService);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function punchOut(AttendanceService $attendanceService)
    {
        try {
            $attendanceService->checkOutUser(auth()->id());
            $this->refreshDashboardData($attendanceService);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    /**
     * Render handles active Eloquent collections safely every lifecycle refresh.
     */
    public function render(AttendanceService $attendanceService)
    {
        $dashboardData = $attendanceService->getAttendanceDashboardData(auth()->id());

        return view('livewire.attendance-card', [
            'employees' => $dashboardData['employees'] ?? [],
        ]);
    }
}
