<?php

namespace App\Http\Controllers;

use App\Enums\DeviceStatus;
use App\Http\Requests\DeviceFilterRequest;
use App\Http\Requests\DeviceRequest;
use App\Http\Resources\DeviceResource;
use App\Models\Device;
use App\Services\RepairService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DeviceController extends Controller
{
    public function index(DeviceFilterRequest $request): AnonymousResourceCollection
    {
        return DeviceResource::collection(
            Device::filter($request->validated())->withCount('repairs')->orderBy('code')->paginate(10)
        );
    }

    public function show(Device $device): DeviceResource
    {
        // with('user') mencegah masalah N+1: satu query untuk semua teknisi.
        return new DeviceResource($device->load(['repairs' => fn ($q) => $q->latest()->latest('id')->with('user')]));
    }

    public function store(DeviceRequest $request): DeviceResource
    {
        $device = new Device($request->safe()->except('retired'));
        $device->status = $request->boolean('retired') ? DeviceStatus::Pensiun : DeviceStatus::Aktif;
        $device->save();

        return new DeviceResource($device);
    }

    public function update(DeviceRequest $request, Device $device, RepairService $repairs): DeviceResource
    {
        $device->fill($request->safe()->except('retired'));

        if ($request->has('retired')) {
            if ($request->boolean('retired')) {
                $device->status = DeviceStatus::Pensiun;
            } elseif ($device->status === DeviceStatus::Pensiun) {
                $repairs->reactivate($device);
            }
        }
        $device->save();

        return new DeviceResource($device);
    }
}
