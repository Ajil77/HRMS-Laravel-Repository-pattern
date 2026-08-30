<?php

namespace App\Repositories\Contracts;

use App\Models\Holiday;

interface HolidayRepositoryInterface
{
    //
    public function holidays();

    public function storeHoliday(array $data);

    public function getEmployeesForHolidayNotification(int $excludeUserId);

    public function updateHoliday(Holiday $holiday, array $data);

    public function destroyHoliday(Holiday $holiday);
}
