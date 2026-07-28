<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'first_name' => $this->customerProfile->first_name,
            'middle_name' => $this->customerProfile->middle_name,
            'last_name' => $this->customerProfile->last_name,
            'phone_number' => $this->phone_number,
            'profile_picture_link' => $this->customerProfile->attachment('profile_picture')?->url,
        ];
    }
}
