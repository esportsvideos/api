<?php

declare(strict_types=1);

namespace App\Enum;

enum ChangeProposalAction: string
{
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
}
