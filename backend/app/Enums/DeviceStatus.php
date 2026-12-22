<?php

namespace App\Enums;

enum DeviceStatus: string
{
    case Aktif = 'aktif';
    case Rusak = 'rusak';
    case Diperbaiki = 'diperbaiki';
    case Pensiun = 'pensiun';
}
