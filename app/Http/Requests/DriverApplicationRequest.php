<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DriverApplicationRequest extends FormRequest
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
            'driver_license_number' => ['required', 'string', 'max:20'],
            'driver_license_expiration_date' => ['required', 'date'],
            'profile_picture_attachment' => ['required', 'image'],
            'driver_license_front_attachment' => ['required', 'image'],
            'driver_license_back_attachment' => ['required', 'image'],
        ];
    }
}
