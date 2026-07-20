<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DriverProfileRequest extends FormRequest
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
            'first_name' => ['required', 'string'],
            'middle_name' => ['nullable', 'string'],
            'last_name' => ['required', 'string'],
            'suffix' => ['nullable', 'string'],
            'driver_license_number' => ['required', 'string', 'max:20'],
            'driver_license_expiration_date' => ['required', 'date'],
            'home_address' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:20'],
            'zip_code' => ['required', 'numeric', 'max:999999'],
            'profile_picture_attachment' => ['required', 'image'],
            'driver_license_front_attachment' => ['required', 'image'],
            'driver_license_back_attachment' => ['required', 'image'],
        ];
    }
}
