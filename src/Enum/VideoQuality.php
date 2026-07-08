<?php

declare(strict_types=1);

namespace App\Enum;

enum VideoQuality: string
{
    case P480 = '480p';
    case P720 = '720p';
    case P1080 = '1080p';
    case SOURCE = 'source';
}
