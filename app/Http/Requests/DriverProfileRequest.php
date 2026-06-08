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
            'driver_license_number' => ['required', 'string', 'max:20'],
            'ltfrb_case_number' => ['required', 'string', 'max:50'],
            'home_address' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:20'],
            'zip_code' => ['required', 'numeric', 'max:999999'],
            'vehicle_type' => ['required', 'string', 'max:30'],
            'license_plate_number' => ['required', 'string', 'max:20'],
            'vehicle_color' => ['required', 'string', 'max:20'],
            'body_number' => ['nullable', 'numeric', 'max:99999'],
            'vehicle_registration_date' => ['required', 'date'],
            'profile_picture_attachment' => ['required', 'image'],
            'driver_license_attachment' => ['required', 'image'],
            'license_plate_attachment' => ['required', 'image'],
            'vehicle_photo_attachment' => ['required', 'image'],
            'ltfrb_franchise_attachment' => ['required', 'image'],
            'orcr_attachment' => ['required', 'image'],
        ];
    }
}
