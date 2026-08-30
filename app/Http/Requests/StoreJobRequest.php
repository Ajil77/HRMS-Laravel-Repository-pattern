<?php

namespace App\Http\Requests;

use App\Enum\StatusData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
        return [
            //

            'job_image' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
            'title' => 'required',
            'description' => 'nullable|max:500',
            'catogery' => 'required',
            'job_type' => 'required',
            'job_level' => 'required',
            'experience' => 'required',
            'qualification' => 'required',
            'gender' => 'required',
            'min_salary' => 'required',
            'max_salary' => 'required',
            'expire_date' => 'required',
            'skills' => 'required',
            'address' => 'required',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'zipcode' => 'required',
            'status' => ['required', Rule::enum(StatusData::class)],
        ];
    }
}
