<?php

namespace App\Repositories\Eloquent;

use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Repositories\Contracts\AttendanceRepositoryInterface;
use DB;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    public function findDailyAttendance(int $userId, string $date)
    {
        return Attendance::where('user_id', $userId)->where('date', $date)->first();
    }

    public function storeAttendance(array $data)
    {
        return Attendance::create($data);
    }

    public function updateAttendance(int $userId, string $date, array $data)
    {
        return Attendance::where('user_id', $userId)->where('date', $date)->update($data);
    }

    public function storeAttendanceLog(array $data)
    {
        return AttendanceLog::create($data);
    }

    public function findLatestActiveLog(int $userId, string $date)
    {
        return AttendanceLog::where('user_id', $userId)->where('date', $date)->whereNull('punch_out')->latest()->first();
    }

    public function findDailyAttendanceLogs(int $userId, string $date)
    {
        return Attendance::where('user_id', $userId)->where('date', $date)->get();
    }

    public function getFirstAttendanceLog(int $userId)
    {
        return Attendance::where('user_id', $userId)->first();
    }

    public function getLatestAttendanceLog(int $userId)
    {
        return AttendanceLog::where('user_id', $userId)->whereNotNull('punch_out')->latest('date')->first();
    }

    private function getBaseAttendanceQuery(string $date)
    {
        return DB::table('users')
            ->leftJoin('attendances', function ($join) use ($date) {
                $join->on('users.id', '=', 'attendances.user_id')
                    ->where('attendances.date', '=', $date);
            })
            ->join('role_user', 'users.id', '=', 'role_user.user_id')
            ->join('profiles', 'users.id', '=', 'profiles.user_id')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->join('department_user', 'users.id', '=', 'department_user.user_id')
            ->join('departments', 'department_user.department_id', '=', 'departments.id')
            // Updated to select punch_in and punch_out, aliasing them as check_in/check_out so your logic doesn't break
            ->select(
                'users.name',
                'attendances.date',
                'attendances.punch_in as check_in',
                'attendances.punch_out as check_out',
                'roles.display_name',
                'departments.department_name'
            )
            ->where('profiles.status', '!=', 'disable')
            ->whereNull('users.deleted_at');
    }

    public function getSuperAdminAttendance(string $date)
    {
        return $this->getBaseAttendanceQuery($date)
            ->where('roles.name', '!=', 'Client')
            ->where('users.id', '!=', 1)
            ->get();
    }

    public function getRoleFilteredAttendance(string $date, int $userId, array $excludedRoles)
    {
        return $this->getBaseAttendanceQuery($date)
            ->whereIn('departments.id', function ($query) use ($userId) {
                $query->select('department_id')
                    ->from('department_user')
                    ->where('user_id', $userId);
            })
            ->whereNotIn('roles.name', $excludedRoles)
            ->get();
    }
}
