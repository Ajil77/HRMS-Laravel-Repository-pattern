<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
// use Illuminate\Support\Facades\Schedule;
// use App\Models\Holiday;
// use App\Jobs\HolidayJob;
// use App\Models\User; // Or your specific employee model
// use App\Enum\StatusData;
// Schedule::call(function () {
//     // 1. Fetch the holiday(s) you need to notify employees about
//     $holiday = Holiday::where('status', StatusData::ACTIVE)->first();

//     if ($holiday) {
//         // 2. Fetch your employees (customize this according to your business logic)
//         $employees = User::all(); // Replace with your repository call if needed

//         // 3. Dispatch the job
//         if ($employees->isNotEmpty()) {
//             HolidayJob::dispatch($employees, $holiday, 'created');
//         }
//     }
// })->everySecond();
