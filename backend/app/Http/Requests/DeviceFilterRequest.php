<?php

namespace App\Http\Requests;

use App\Enums\DeviceStatus;
use App\Enums\DeviceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Filter yang sama dipakai oleh daftar perangkat dan ekspor CSV. */
class DeviceFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::enum(DeviceType::class)],
            'status' => ['nullable', Rule::enum(DeviceStatus::class)],
        ];
    }
}
