<?php

declare(strict_types=1);

namespace App\Exception;

use App\Enum\ErrorCode;
use Symfony\Component\HttpFoundation\Response;

class InvalidJsonBodyException extends ApiException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::INVALID_JSON_BODY, Response::HTTP_BAD_REQUEST, 'Invalid JSON body.');
    }
}
