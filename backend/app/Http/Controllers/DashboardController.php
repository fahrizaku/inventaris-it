<?php

namespace App\Http\Controllers;

use App\Enums\DeviceStatus;
use App\Http\Resources\RepairResource;
use App\Models\Device;
use App\Models\Repair;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $counts = Device::query()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return response()->json([
            'total' => (int) $counts->sum(),
            'by_status' => collect(DeviceStatus::cases())
                ->mapWithKeys(fn (DeviceStatus $s) => [$s->value => (int) ($counts[$s->value] ?? 0)]),
            'most_repaired' => Device::has('repairs')->withCount('repairs')
                ->orderByDesc('repairs_count')->orderBy('code')->limit(5)->get(['id', 'code', 'name']),
            'recent_repairs' => RepairResource::collection(
                Repair::with(['device', 'user'])->latest()->latest('id')->limit(5)->get()
            ),
        ]);
    }
}
