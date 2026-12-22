<?php

namespace App\Http\Resources;

use App\Models\Repair;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Repair */
class RepairResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'problem' => $this->problem,
            'action' => $this->action,
            'status' => $this->status,
            'technician' => $this->whenLoaded('user', fn () => $this->user->name),
            'device' => $this->whenLoaded('device', fn () => $this->device->only('id', 'code', 'name')),
            'reported_at' => $this->created_at,
            'finished_at' => $this->finished_at,
        ];
    }
}
