<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DeviceExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_ditolak(): void
    {
        $this->getJson('/api/devices/export')->assertUnauthorized();
    }

    public function test_ekspor_mengikuti_filter_dan_tidak_terpotong_halaman(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Device::factory()->count(12)->create(['type' => 'printer']);
        Device::factory()->create(['code' => 'LAP-1', 'type' => 'laptop']);

        $csv = $this->get('/api/devices/export?type=printer')->assertOk()->assertDownload('perangkat.csv')->streamedContent();

        $this->assertCount(13, explode("\n", trim($csv))); // 1 judul + 12 printer
        $this->assertStringNotContainsString('LAP-1', $csv);
    }

    public function test_rumus_excel_dinetralkan(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Device::factory()->create(['name' => '=1+1']);

        $this->assertStringContainsString(",'=1+1,", $this->get('/api/devices/export')->streamedContent());
    }
}
