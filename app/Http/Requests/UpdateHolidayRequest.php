<?php

namespace App\Http\Requests;

use App\Enum\StatusData;
use App\Models\holiday;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateHolidayRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected string $errorBagName = 'HolidayEditBag';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Safely gets the ID whether the route parameter is an integer ID or a Holiday model instance
        $holidayParam = $this->route('holiday');
        $holidayId = $holidayParam instanceof holiday ? $holidayParam->id : $holidayParam;

        return [
            'title' => 'required|unique:holidays,title,'.$holidayId,
            'description' => 'required|string',
            'holiday_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:holiday_date',
            'status' => ['required', Rule::enum(StatusData::class)],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect()
                ->back()
                ->withErrors($validator, $this->errorBagName)
                ->withInput()
        );
    }
}
