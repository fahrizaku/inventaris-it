<?php

namespace App\Http\Resources;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Device */
class DeviceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'type' => $this->type,
            'location' => $this->location,
            'status' => $this->status,
            'purchased_at' => $this->purchased_at?->toDateString(),
            'notes' => $this->notes,
            'repairs_count' => $this->whenCounted('repairs'),
            'repairs' => RepairResource::collection($this->whenLoaded('repairs')),
        ];
    }
}
