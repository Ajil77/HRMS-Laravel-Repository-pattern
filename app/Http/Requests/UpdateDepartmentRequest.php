<?php

namespace App\Http\Requests;

use App\Enum\StatusData;
use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Optional: Ensure the user is authorized to update
        return true;
    }

    public function rules(): array
    {
        // Retrieve the department ID dynamically from the route
        $department = $this->route('department');
        $departmentId = $department ? $department->id : null;

        return [
            'department_name' => [
                'required',
                'string',
                Rule::unique('departments', 'department_name')->ignore($departmentId),
            ],
            'description' => 'required|string',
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
