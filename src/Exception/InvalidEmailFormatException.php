<?php

declare(strict_types=1);

namespace App\Exception;

use App\Enum\ErrorCode;
use Symfony\Component\HttpFoundation\Response;

class InvalidEmailFormatException extends ApiException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::INVALID_EMAIL_FORMAT, Response::HTTP_BAD_REQUEST, 'The email field is not in a valid format.');
    }
}
