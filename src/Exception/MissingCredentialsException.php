<?php

declare(strict_types=1);

namespace App\Exception;

use App\Enum\ErrorCode;
use Symfony\Component\HttpFoundation\Response;

class MissingCredentialsException extends ApiException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::MISSING_CREDENTIALS, Response::HTTP_BAD_REQUEST, "Request body must contain 'email' and 'password' fields.");
    }
}
