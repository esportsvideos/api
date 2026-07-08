<?php

declare(strict_types=1);

namespace App\Enum;

enum VideoLinkType: string
{
    case DIRECT_LINK = 'direct_link';
    case STREAMING = 'streaming';
}
