<?php

namespace App\Http\Requests;

use App\Enum\StatusData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreDepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected string $errorBagName = 'departmentbag';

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
            'department_name' => 'required|unique:departments,department_name',
            'description' => 'required',
            'status' => ['required', Rule::enum(StatusData::class)], // Fixed array key and syntax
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
