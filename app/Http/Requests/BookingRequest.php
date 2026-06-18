<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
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
            'pickup_longitude' => ['required', 'numeric', 'between:-180,180'],
            'pickup_latitude' => ['required', 'numeric', 'between:-90,90'],
            'pickup_place_id' => ['nullable', 'string'],
            'dropoff_longitude' => ['required', 'numeric', 'between:-180,180'],
            'dropoff_latitude' => ['required', 'numeric', 'between:-90,90'],
            'dropoff_place_id' => ['nullable', 'string'],
            'scheduled_at' => ['nullable', 'date'],
            'fare' => ['required', 'numeric', 'max:999999999999.99'],
            'payment_method' => ['required', Rule::in(['cash', 'wallet', 'gcash'])],
        ];
    }
}
