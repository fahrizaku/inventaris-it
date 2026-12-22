<?php

namespace App\Enums;

enum RepairStatus: string
{
    case Dilaporkan = 'dilaporkan';
    case Dikerjakan = 'dikerjakan';
    case Selesai = 'selesai';
}
