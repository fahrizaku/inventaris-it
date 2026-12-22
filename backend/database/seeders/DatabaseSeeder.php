<?php

namespace Database\Seeders;

use App\Enums\DeviceStatus;
use App\Enums\RepairStatus;
use App\Models\Device;
use App\Models\User;
use App\Services\RepairService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/** Semua nama, ruang, dan perangkat di sini fiktif. */
class DatabaseSeeder extends Seeder
{
    public function run(RepairService $repairs): void
    {
        User::factory()->admin()->create(['name' => 'Admin Demo', 'email' => 'admin@contoh.test']);
        $teknisi = User::factory()->create(['name' => 'Teknisi Demo', 'email' => 'teknisi@contoh.test']);

        $rows = [
            ['KOM-001', 'PC Administrasi 1', 'komputer', 'Ruang Administrasi', '2023-02-10'],
            ['KOM-002', 'PC Administrasi 2', 'komputer', 'Ruang Administrasi', '2023-02-10'],
            ['KOM-003', 'PC Kasir', 'komputer', 'Loket Depan', '2022-08-01'],
            ['KOM-004', 'PC Gudang', 'komputer', 'Gudang', '2019-05-20'],
            ['LAP-001', 'Laptop Rapat', 'laptop', 'Ruang Rapat', '2024-01-15'],
            ['LAP-002', 'Laptop Keuangan', 'laptop', 'Ruang Keuangan', '2024-06-03'],
            ['PRN-001', 'Printer Keuangan', 'printer', 'Ruang Keuangan', '2021-11-11'],
            ['PRN-002', 'Printer Struk', 'printer', 'Loket Depan', '2022-08-01'],
            ['PRN-003', 'Printer Label', 'printer', 'Gudang', '2023-09-09'],
            ['RTR-001', 'Router Utama', 'router', 'Ruang Server', '2022-03-17'],
            ['RTR-002', 'Router Lantai 2', 'router', 'Lantai 2', '2022-03-17'],
            ['LNY-001', 'Proyektor', 'lainnya', 'Ruang Rapat', '2020-10-05'],
        ];
        foreach ($rows as [$code, $name, $type, $location, $date]) {
            Device::create(['code' => $code, 'name' => $name, 'type' => $type, 'location' => $location, 'purchased_at' => $date, 'status' => DeviceStatus::Aktif]);
        }

        // [kode, masalah, tindakan, status]
        $history = [
            ['PRN-001', 'Kertas sering macet', 'Membersihkan rol penarik kertas', 'selesai'],
            ['PRN-001', 'Hasil cetak bergaris', 'Membersihkan head dan mengisi tinta', 'selesai'],
            ['KOM-003', 'Komputer mati sendiri', 'Mengganti pasta termal dan membersihkan kipas', 'selesai'],
            ['RTR-002', 'Wi-Fi lantai 2 sering putus', 'Mengganti kanal Wi-Fi', 'selesai'],
            ['PRN-001', 'Printer tidak terdeteksi komputer', null, 'dikerjakan'],
            ['KOM-002', 'Layar biru saat dinyalakan', null, 'dikerjakan'],
            ['PRN-002', 'Struk tercetak kosong', null, 'dilaporkan'],
        ];
        foreach ($history as $i => [$code, $problem, $action, $status]) {
            // Mundurkan jam supaya riwayat contoh punya tanggal yang berbeda.
            Carbon::setTestNow(now()->subDays((count($history) - $i) * 6));
            $repair = $repairs->report(Device::firstWhere('code', $code), $teknisi, $problem);
            if ($status !== RepairStatus::Dilaporkan->value) {
                $repairs->update($repair, ['status' => $status, 'action' => $action]);
            }
            Carbon::setTestNow();
        }

        Device::firstWhere('code', 'KOM-004')->update(['status' => DeviceStatus::Pensiun, 'notes' => 'Terlalu lama untuk sistem operasi baru.']);
    }
}
