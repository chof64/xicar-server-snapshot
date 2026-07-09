<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DashboardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Must be a real calendar date — prevents arbitrary strings from hitting whereDate()
            'date'   => ['sometimes', 'nullable', 'date_format:Y-m-d'],

            // Whitelist only known statuses — prevents unknown values from reaching the DB
            'status' => ['sometimes', 'nullable', 'string', 'in:pending,scheduled,in_progress,completed,canceled,no_driver_found,closed'],

            // Capped at 100 chars — prevents unreasonably large LIKE payloads
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],

            'chart_view' => ['sometimes', 'nullable', 'string', 'in:day,month,year'],
            'quarter'    => ['sometimes', 'nullable', 'integer', 'in:1,2,3,4'],
            'month'      => ['sometimes', 'nullable', 'integer', 'min:1', 'max:12'],
            'year'       => ['sometimes', 'nullable', 'integer', 'min:2020', 'max:2050'],
        ];
    }
}
