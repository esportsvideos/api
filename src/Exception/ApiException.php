<?php

declare(strict_types=1);

namespace App\Exception;

use App\Enum\ErrorCode;
use Symfony\Component\HttpKernel\Exception\HttpException;

abstract class ApiException extends HttpException
{
    public function __construct(
        public readonly ErrorCode $errorCode,
        int $statusCode,
        string $message,
    ) {
        parent::__construct($statusCode, $message);
    }
}
