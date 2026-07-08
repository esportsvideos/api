<?php

declare(strict_types=1);

namespace App\Enum;

enum VideoFormat: string
{
    case AVI = 'avi';
    case MKV = 'mkv';
    case MP4 = 'mp4';
    case MOV = 'mov';
    case WMV = 'wmv';
}
