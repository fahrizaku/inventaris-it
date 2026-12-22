<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeviceFilterRequest;
use App\Models\Device;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DeviceExportController extends Controller
{
    public function __invoke(DeviceFilterRequest $request): StreamedResponse
    {
        $devices = Device::filter($request->validated())->withCount('repairs')->orderBy('code');

        return response()->streamDownload(function () use ($devices) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // Penanda UTF-8 supaya Excel membaca huruf khusus dengan benar.
            fputcsv($file, ['Kode', 'Nama', 'Jenis', 'Lokasi', 'Status', 'Tanggal beli', 'Jumlah perbaikan', 'Catatan'], escape: '');

            // lazy() mengambil data sedikit demi sedikit, jadi memori tetap hemat walau datanya banyak.
            foreach ($devices->lazy(500) as $device) {
                fputcsv($file, array_map($this->safe(...), [
                    $device->code,
                    $device->name,
                    $device->type->value,
                    $device->location,
                    $device->status->value,
                    $device->purchased_at?->toDateString(),
                    $device->repairs_count,
                    $device->notes,
                ]), escape: '');
            }
            fclose($file);
        }, 'perangkat.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Teks berawalan = + - @ bisa dijalankan Excel sebagai rumus, jadi diberi tanda petik. */
    private function safe(string|int|null $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
