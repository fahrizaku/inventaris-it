<?php

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Enums\RepairStatus;
use App\Models\Device;
use App\Models\Repair;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Status perangkat selalu mengikuti perbaikannya. Keduanya diubah dalam satu
 * transaksi, jadi tidak mungkin hanya salah satu yang tersimpan.
 */
class RepairService
{
    public function report(Device $device, User $user, string $problem): Repair
    {
        return DB::transaction(function () use ($device, $user, $problem) {
            $device = Device::lockForUpdate()->findOrFail($device->id);

            if ($device->status === DeviceStatus::Pensiun) {
                throw ValidationException::withMessages([
                    'problem' => 'Perangkat ini sudah pensiun, jadi tidak bisa dilaporkan rusak.',
                ]);
            }

            $repair = $device->repairs()->make([
                'problem' => $problem,
                'status' => RepairStatus::Dilaporkan,
            ]);
            $repair->user()->associate($user);
            $repair->save();

            $this->syncDeviceStatus($device);

            return $repair;
        });
    }

    /** @param array{status: string, action?: ?string} $data */
    public function update(Repair $repair, array $data): Repair
    {
        return DB::transaction(function () use ($repair, $data) {
            $device = Device::lockForUpdate()->findOrFail($repair->device_id);
            $repair->refresh();

            $status = RepairStatus::from($data['status']);
            $repair->fill([
                'status' => $status,
                'action' => array_key_exists('action', $data) ? $data['action'] : $repair->action,
                'finished_at' => $status === RepairStatus::Selesai ? ($repair->finished_at ?? now()) : null,
            ])->save();

            $this->syncDeviceStatus($device);

            return $repair;
        });
    }

    /** Mengaktifkan lagi perangkat pensiun. Perbaikan yang belum selesai tetap dihitung. */
    public function reactivate(Device $device): void
    {
        $device->status = DeviceStatus::Aktif;
        $this->syncDeviceStatus($device);
    }

    private function syncDeviceStatus(Device $device): void
    {
        if ($device->status === DeviceStatus::Pensiun) {
            return;
        }

        $open = $device->repairs()->where('status', '!=', RepairStatus::Selesai)->pluck('status');

        $device->update(['status' => match (true) {
            $open->isEmpty() => DeviceStatus::Aktif,
            $open->contains(RepairStatus::Dikerjakan) => DeviceStatus::Diperbaiki,
            default => DeviceStatus::Rusak,
        }]);
    }
}
