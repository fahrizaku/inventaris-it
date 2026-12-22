<?php

namespace Database\Factories;

use App\Enums\DeviceStatus;
use App\Enums\DeviceType;
use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Device> */
class DeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('DEV-####'),
            'name' => 'Perangkat '.fake()->word(),
            'type' => fake()->randomElement(DeviceType::cases()),
            'location' => 'Ruang '.fake()->randomLetter(),
            'status' => DeviceStatus::Aktif,
        ];
    }
}
