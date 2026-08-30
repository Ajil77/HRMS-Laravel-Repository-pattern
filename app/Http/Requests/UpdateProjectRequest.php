<?php

namespace App\Http\Requests;

use App\Enum\PriorityData;
use App\Enum\StatusData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected string $errorBagName = 'projectEditBag';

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
            'project_name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'priority' => ['required', Rule::enum(PriorityData::class)],
            'project_value' => 'required|string',
            'price_type' => 'required|string',
            'description' => 'nullable|string',
            'file_name' => 'nullable|file|mimes:pdf,docx,txt|max:10240',
            'status' => ['required', Rule::enum(StatusData::class)],
            'members' => 'required|array',
            'members.*' => 'exists:users,id',
            'teamleads' => 'required|array',
            'teamleads.*' => 'exists:users,id',
            'projectmanagers' => 'required|array',
            'projectmanagers.*' => 'exists:users,id',
            'clients' => 'required|exists:users,id',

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
