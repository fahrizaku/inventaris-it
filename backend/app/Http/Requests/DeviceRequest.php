<?php

namespace App\Http\Requests;

use App\Enums\DeviceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Dipakai untuk menambah dan mengubah perangkat. Hanya admin yang boleh. */
class DeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('devices')->ignore($this->route('device'))],
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::enum(DeviceType::class)],
            'location' => ['required', 'string', 'max:100'],
            // Rusak dan diperbaiki diatur otomatis dari data perbaikan.
            'retired' => ['sometimes', 'boolean'],
            'purchased_at' => ['nullable', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode', 'name' => 'nama', 'type' => 'jenis', 'location' => 'lokasi',
            'purchased_at' => 'tanggal beli', 'notes' => 'catatan',
        ];
    }
}
