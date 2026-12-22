<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DeviceTest extends TestCase
{
    use RefreshDatabase;

    private array $payload = ['code' => 'PRN-9', 'name' => 'Printer', 'type' => 'printer', 'location' => 'Loket'];

    public function test_tamu_ditolak(): void
    {
        $this->getJson('/api/devices')->assertUnauthorized();
    }

    public function test_admin_bisa_menambah_perangkat(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/devices', $this->payload)
            ->assertCreated()->assertJsonPath('data.status', 'aktif');
    }

    public function test_teknisi_tidak_bisa_menambah_atau_mengubah_perangkat(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $device = Device::factory()->create();

        $this->postJson('/api/devices', $this->payload)->assertForbidden();
        $this->putJson("/api/devices/{$device->id}", $this->payload)->assertForbidden();
    }

    public function test_kode_harus_unik_tetapi_boleh_sama_dengan_kodenya_sendiri(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());
        $device = Device::factory()->create(['code' => 'PRN-9']);

        $this->postJson('/api/devices', $this->payload)
            ->assertUnprocessable()->assertJsonValidationErrors(['code' => 'Kode sudah dipakai.']);
        $this->putJson("/api/devices/{$device->id}", $this->payload)->assertOk();
    }

    public function test_pencarian_digabung_dengan_filter(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Device::factory()->create(['code' => 'A-1', 'name' => 'Printer Kasir', 'type' => 'printer']);
        Device::factory()->create(['code' => 'A-2', 'name' => 'Laptop Kasir', 'type' => 'laptop']);
        Device::factory()->create(['code' => 'A-3', 'name' => 'Printer Gudang', 'type' => 'printer', 'location' => 'Gudang']);

        $this->getJson('/api/devices?q=kasir&type=printer')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.code', 'A-1');
    }

    public function test_tanda_persen_dicari_sebagai_huruf_biasa(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Device::factory()->count(2)->create();

        $this->getJson('/api/devices?q='.urlencode('%'))->assertJsonCount(0, 'data');
    }
}
