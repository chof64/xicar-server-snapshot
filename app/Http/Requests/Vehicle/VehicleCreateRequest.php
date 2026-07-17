<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VehicleCreateRequest extends FormRequest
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
            'service_type_id' => ['required', 'exists:vehicles,id'],
            'ltfrb_case_number' => ['required', 'string'],
            'vehicle_type' => ['required', 'string'],
            'license_plate_number' => ['required', 'string'],
            'vehicle_color' => ['required', 'string'],
            'body_number' => ['required', 'numeric'],
            'vehicle_registration_date' => ['required', 'date'],
            
            'license_plate_attachment' => ['required', 'image'],

            'ltfrb_franchise_attachments' => ['required', 'array', 'min:1', 'max:2'],
            'ltfrb_franchines_attachments.*' => ['image'],

            'orcr_attachments' => ['required', 'array', 'min:2', 'max:2'],
            'orcr_attachments.*' => ['required', 'image'],

            'vehicle_photo_attachments' => ['required', 'array', 'min:4','max:4'],
            'vehicle_photo_attachments.*' => ['image'], 
        ];
    }
}
