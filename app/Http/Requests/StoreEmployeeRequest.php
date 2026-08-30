<?php

namespace App\Http\Requests;

use App\Enum\StatusData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected string $errorBagName = 'employeepostBag';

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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'user_name' => 'required|unique:profiles,user_name',
            'avatar' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
            'phone_number' => 'nullable|max:10',
            'joining_date' => 'required|date',
            'birth_date' => 'required|date',
            'about' => 'required|string',
            'status' => ['required', Rule::enum(StatusData::class)],
            'department' => 'required|exists:departments,id',
            'designation' => 'required|exists:designations,id',
            'role' => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',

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
