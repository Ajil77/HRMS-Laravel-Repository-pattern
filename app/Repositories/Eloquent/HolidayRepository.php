<?php

namespace App\Repositories\Eloquent;

use App\Enum\StatusData;
use App\Models\Holiday;
use App\Models\User;
use App\Repositories\Contracts\HolidayRepositoryInterface;

class HolidayRepository implements HolidayRepositoryInterface
{
    public function holidays()
    {
        if (auth()->user()->hasRole('employee')) {
            return $query->where('status', StatusData::ACTIVE);
        }

        return Holiday::all();
    }

    public function storeHoliday(array $data)
    {
        return Holiday::create($data);
    }

    public function updateHoliday(Holiday $holiday, array $data)
    {

        $holiday->update($data);

        return $holiday;
    }

    public function destroyHoliday(Holiday $holiday)
    {

        return $holiday->delete();
    }

    // user who create holiday that person does not get holiday
    public function getEmployeesForHolidayNotification(int $excludeUserId)
    {
        return User::where('id', '!=', $excludeUserId)
            ->whereHas('profile', fn ($q) => $q->active())
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Client'))
            ->get();
    }
}
