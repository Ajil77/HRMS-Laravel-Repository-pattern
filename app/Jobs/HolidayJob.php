<?php

namespace App\Jobs;

use App\Models\Holiday;
use App\Notifications\HolidayNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class HolidayJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected Collection $employees,
        protected Holiday $holiday,
        protected string $action
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Fail-safe check to ensure collection is not empty when executing in background
        if ($this->employees->isNotEmpty()) {
            Notification::send($this->employees, new HolidayNotification($this->holiday, $this->action));
        }
    }
}
