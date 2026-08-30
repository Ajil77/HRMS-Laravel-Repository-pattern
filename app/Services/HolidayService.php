<?php

namespace App\Services;

use App\Enum\StatusData;
use App\Jobs\HolidayJob;
use App\Models\Holiday;
// use App\Notifications\HolidayDeleted;
// use App\Notifications\HolidayPublished;
// use App\Notifications\HolidayUpdated;
use App\Repositories\Contracts\HolidayRepositoryInterface;

class HolidayService
{
    /**
     * Create a new class instance.
     */
    protected $holidayRepo;

    public function __construct(HolidayRepositoryInterface $holidayRepo)
    {
        //
        $this->holidayRepo = $holidayRepo;
    }

    public function getHolidayData()
    {
        return $this->holidayRepo->holidays();
    }

    public function storeHolidayData(array $data, $user)
    {

        $data['status'] = $data['status'] ?? StatusData::Active->value;
        $data['user_id'] = $user->id;

        $holiday = $this->holidayRepo->storeHoliday($data);

        if ($data['status'] === 'active') {
            $employees = $this->holidayRepo->getEmployeesForHolidayNotification($user->id);

            if ($employees->isNotEmpty()) {
                HolidayJob::dispatch($employees, $holiday, 'created');
            }
        }

        return $holiday;
    }

    public function updateHolidayData(Holiday $holiday, array $data, $user): Holiday
    {
        $data['status'] = $data['status'] ?? StatusData::Active->value;
        $data['user_id'] = $user->id;

        $holiday = $this->holidayRepo->updateHoliday($holiday, $data);

        if ($data['status'] === 'active') {

            $employees = $this->holidayRepo->getEmployeesForHolidayNotification($user->id);

            if ($employees->isNotEmpty()) {
                HolidayJob::dispatch($employees, $holiday, 'updated');
            }
        }

        return $holiday;
    }

    public function destroyHolidayData($holiday, $user)
    {
        $status = $holiday->status;
        $employees = collect();

        //  Safe check: Extract the value string if it is an Enum object, or use it directly if it's already a string
        $statusValue = is_object($status) ? $status->value : $status;

        // Check the lowercase value safely
        if (strtolower($statusValue) === 'active') {
            $employees = $this->holidayRepo->getEmployeesForHolidayNotification($user->id);
        }

        $holidayDetails = [
            'id' => $holiday->id,
            'title' => $holiday->title,
            'holiday_date' => $holiday->holiday_date,
        ];

        $isDeleted = $this->holidayRepo->destroyHoliday($holiday);

        if ($isDeleted && $employees->isNotEmpty()) {
            HolidayJob::dispatch($employees, $holiday, 'deleted');
        }

        return $isDeleted;
    }
}
