<?php

namespace App\Enums;

enum DeviceType: string
{
    case Komputer = 'komputer';
    case Laptop = 'laptop';
    case Printer = 'printer';
    case Router = 'router';
    case Lainnya = 'lainnya';
}
