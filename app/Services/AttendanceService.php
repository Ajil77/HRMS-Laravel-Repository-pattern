<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\AttendanceRepositoryInterface;

class AttendanceService
{
    protected $attendanceRepo;

    public function __construct(AttendanceRepositoryInterface $attendanceRepo)
    {
        $this->attendanceRepo = $attendanceRepo;
    }

    public function checkInUser(int $userId): void
    {
        $date = date('Y-m-d');
        $time = date('H:i:s');

        $data = [
            'user_id' => $userId,
            'date' => $date,
            'punch_in' => $time,
        ];

        $attendance = $this->attendanceRepo->findDailyAttendance($userId, $date);

        if (! $attendance) {
            $this->attendanceRepo->storeAttendance($data);
        }

        $this->attendanceRepo->storeAttendanceLog($data);
    }

    public function checkOutUser(int $userId): void
    {
        $date = date('Y-m-d');
        $time = date('H:i:s');

        $activeLog = $this->attendanceRepo->findLatestActiveLog($userId, $date);
        if ($activeLog) {
            $activeLog->update(['punch_out' => $time]);
        }

        $this->attendanceRepo->updateAttendance($userId, $date, ['punch_out' => $time]);
    }

    public function getAttendanceDashboardData(int $userId): array
    {
        $date = date('Y-m-d');

        $firstData = $this->attendanceRepo->findDailyAttendance($userId, $date);
        $punchCheck = $this->attendanceRepo->findLatestActiveLog($userId, $date);
        $datas = $this->attendanceRepo->findDailyAttendanceLogs($userId, $date);

        $employees = User::with(['profile', 'roles'])
            ->where('id', $userId)
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Client'))
            ->get();

        $productionTime = $this->calculateProductionTime($firstData, $userId, $date);

        return [
            'firstData' => $firstData,
            'punch_check' => $punchCheck,
            'employees' => $employees,
            'production_time' => $productionTime,
            'datas' => $datas,
        ];

    }

    public function calculateProductionTime($firstData, int $userId, string $date): string
    {
        if (! $firstData) {
            return '00:00:00';
        }

        $checkInLast = is_string($firstData->punch_in) ? strtotime($firstData->punch_in) : $firstData->punch_in->getTimestamp();

        if (! empty($firstData->check_out)) {
            $checkOutLast = is_string($firstData->punch_out) ? strtotime($firstData->punch_out) : $firstData->punch_out->getTimestamp();
        } else {
            $lastLog = $this->attendanceRepo->findLatestActiveLog($userId, $date);
            $fallbackTime = $lastLog ? $lastLog->punch_in : $firstData->punch_in;
            $checkOutLast = is_string($fallbackTime) ? strtotime($fallbackTime) : $fallbackTime->getTimestamp();
        }

        $diffInSeconds = $checkOutLast - $checkInLast;

        return date('H:i:s', $diffInSeconds);
    }

    public function getAttendanceBasedRole(User $user)
    {
        $date = date('Y-m-d');
        $datas = collect();

        if ($user->hasRole('superAdmin')) {
            $datas = $this->attendanceRepo->getSuperAdminAttendance($date);
        } elseif ($user->hasRole('Project_Manager')) {
            $datas = $this->attendanceRepo->getRoleFilteredAttendance($date, $user->id, ['Client', 'superAdmin', 'HR', 'Project_Manager', 'ceo']);
        } elseif ($user->hasRole('TL')) {
            $datas = $this->attendanceRepo->getRoleFilteredAttendance($date, $user->id, ['Client', 'superAdmin', 'HR', 'Project_Manager', 'ceo', 'TL']);
        } elseif ($user->hasRole('HR')) {
            $datas = $this->attendanceRepo->getRoleFilteredAttendance($date, $user->id, ['Client', 'superAdmin', 'HR', 'ceo']);
        }

        return [
            'datas' => $datas,
            'presentData' => $datas->whereNotNull('check_in')->count(),
            'absentdata' => $datas->whereNull('check_in')->count(),
        ];
    }
}
