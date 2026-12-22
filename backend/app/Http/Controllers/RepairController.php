<?php

namespace App\Http\Controllers;

use App\Enums\RepairStatus;
use App\Http\Resources\RepairResource;
use App\Models\Device;
use App\Models\Repair;
use App\Services\RepairService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RepairController extends Controller
{
    public function __construct(private readonly RepairService $repairs) {}

    public function store(Request $request, Device $device): RepairResource
    {
        $data = $request->validate(['problem' => ['required', 'string', 'max:500']], [], ['problem' => 'masalah']);

        $repair = $this->repairs->report($device, $request->user(), $data['problem']);

        return new RepairResource($repair->load('user'));
    }

    public function update(Request $request, Repair $repair): RepairResource
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(RepairStatus::class)],
            // Tindakan wajib diisi kalau perbaikan ditandai selesai.
            'action' => ['nullable', 'string', 'max:500', Rule::requiredIf($request->input('status') === RepairStatus::Selesai->value)],
        ], [], ['action' => 'tindakan']);

        return new RepairResource($this->repairs->update($repair, $data)->load('user'));
    }
}
