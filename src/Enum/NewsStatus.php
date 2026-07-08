<?php

declare(strict_types=1);

namespace App\Enum;

enum NewsStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';
}
