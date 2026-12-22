<?php

namespace Tests\Feature;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RepairTest extends TestCase
{
    use RefreshDatabase;

    private Device $device;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
        $this->device = Device::factory()->create();
    }

    private function report(): int
    {
        return $this->postJson("/api/devices/{$this->device->id}/repairs", ['problem' => 'Macet'])
            ->assertCreated()->json('data.id');
    }

    private function assertDevice(DeviceStatus $status): void
    {
        $this->assertSame($status, $this->device->fresh()->status);
    }

    public function test_status_perangkat_mengikuti_perbaikan(): void
    {
        $id = $this->report();
        $this->assertDevice(DeviceStatus::Rusak);

        $this->patchJson("/api/repairs/$id", ['status' => 'dikerjakan'])->assertOk();
        $this->assertDevice(DeviceStatus::Diperbaiki);

        $this->patchJson("/api/repairs/$id", ['status' => 'selesai', 'action' => 'Rol dibersihkan'])
            ->assertOk()->assertJsonPath('data.action', 'Rol dibersihkan');
        $this->assertDevice(DeviceStatus::Aktif);
    }

    public function test_perangkat_belum_aktif_kalau_masih_ada_perbaikan_lain(): void
    {
        $first = $this->report();
        $this->report();

        $this->patchJson("/api/repairs/$first", ['status' => 'selesai', 'action' => 'Beres'])->assertOk();

        $this->assertDevice(DeviceStatus::Rusak);
    }

    public function test_tindakan_wajib_saat_selesai(): void
    {
        $this->patchJson('/api/repairs/'.$this->report(), ['status' => 'selesai'])
            ->assertUnprocessable()->assertJsonValidationErrors(['action' => 'Tindakan wajib diisi.']);
        $this->assertDevice(DeviceStatus::Rusak);
    }

    public function test_perangkat_pensiun_tidak_bisa_dilaporkan(): void
    {
        $this->device->update(['status' => DeviceStatus::Pensiun]);

        $this->postJson("/api/devices/{$this->device->id}/repairs", ['problem' => 'Macet'])->assertUnprocessable();
        $this->assertDatabaseEmpty('repairs');
    }

    public function test_perangkat_yang_diaktifkan_lagi_tetap_rusak_kalau_perbaikan_belum_selesai(): void
    {
        $this->report();
        $this->device->update(['status' => DeviceStatus::Pensiun]);
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->putJson("/api/devices/{$this->device->id}", [
            'code' => 'X-1', 'name' => 'X', 'type' => 'printer', 'location' => 'Y', 'retired' => false,
        ])->assertOk()->assertJsonPath('data.status', 'rusak');
    }
}
