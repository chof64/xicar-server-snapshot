<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class MotorcycleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $groupedAttachments = [
            'license_plate' => null,
            'ltfrb_franchise' => [],
            'orcr' => [],
            'vehicle_photos' => []
        ];

        foreach ($this->attachments as $attachment) {
            if ($attachment->type === 'license_plate') {
                $groupedAttachments['license_plate'] = $attachment->url;
            } 
            elseif (Str::startsWith($attachment->type, 'ltfrb_franchise_')) {
                $groupedAttachments['ltfrb_franchise'][] = $attachment->url;
            } 
            elseif (Str::startsWith($attachment->type, 'orcr_attachment_')) {
                $groupedAttachments['orcr'][] = $attachment->url;
            } 
            elseif (Str::startsWith($attachment->type, 'vehicle_photo_attachment_')) {
                $groupedAttachments['vehicle_photos'][] = $attachment->url;
            }
        }

        return [
            ...parent::toArray($request),
            'attachments' => $groupedAttachments,
        ];
    }
}
