<?php

namespace App\Http\Requests;

use App\Enum\StatusData;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected string $errorBagName = 'ClientEditBag';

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
        // Grabs the User model injected directly from Route Model Binding
        $client = $this->route('client');

        // Fallback in case your route wildcard parameter name is explicitly named '{id}'
        if (! $client instanceof User) {
            $client = User::findOrFail($this->route('id') ?? $this->client);
        }

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$client->id,
            'password' => 'nullable|min:6',
            'user_name' => 'required|unique:profiles,user_name,'.($client->profile->id ?? 0),
            'avatar' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
            'phone_number' => 'nullable|max:15',
            'birth_date' => 'required|date',
            'joining_date' => 'required|date',
            'about' => 'required|string',
            'status' => ['required', Rule::enum(StatusData::class)],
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
