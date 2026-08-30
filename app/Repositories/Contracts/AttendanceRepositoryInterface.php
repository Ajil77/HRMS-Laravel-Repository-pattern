<?php

namespace App\Repositories\Contracts;

interface AttendanceRepositoryInterface
{
    //
    public function findDailyAttendance(int $userId, string $date);

    public function storeAttendance(array $data);

    public function updateAttendance(int $userId, string $date, array $data);

    public function storeAttendanceLog(array $data);

    public function findLatestActiveLog(int $userId, string $date);

    public function findDailyAttendanceLogs(int $userId, string $date);

    public function getFirstAttendanceLog(int $userId);

    public function getLatestAttendanceLog(int $userId);

    public function getSuperAdminAttendance(string $date);

    public function getRoleFilteredAttendance(string $date, int $userId, array $excludedRoles);
}
