<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHolidayRequest;
use App\Http\Requests\UpdateHolidayRequest;
use App\Models\Holiday;
use App\Services\HolidayService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class HolidayController extends Controller
{
    //
    use AuthorizesRequests;

    protected $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;

    }

    public function index()
    {
        $this->authorize('viewAny', Holiday::class);
        $holidays = $this->holidayService->getHolidayData();

        return view('Hrm.holiday-management', compact('holidays'));
    }

    public function store(StoreHolidayRequest $request)
    {
        $this->authorize('create', Holiday::class);

        $this->holidayService->storeHolidayData(
            $request->validated(),
            $request->user()
        );

        return to_route('holidays.index')->with('success', 'holidays created');
    }

    public function update(UpdateHolidayRequest $request, Holiday $holiday)
    {

        $this->authorize('update', $holiday);
        // $this->authorize('update', Holiday::class);
        $this->holidayService->updateHolidayData($holiday, $request->validated(), $request->user());

        return redirect()->back()->with('success', 'holiday has been updated');

    }

    public function destroy(Holiday $holiday)
    {
        $this->authorize('delete', $holiday);
        $this->holidayService->destroyHolidayData($holiday, auth()->user());

        return redirect()->back()->with('success', 'holiday has been deleted');
    }
}
