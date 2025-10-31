<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFluidIntakeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount_ml' => 'required|integer|min:50|max:3000',
            'type' => ['required', \Illuminate\Validation\Rule::in(\App\Models\Enum\FluidType::values())],
            'logged_at' => 'nullable|date',
        ];
    }
}
