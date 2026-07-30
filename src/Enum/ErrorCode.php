<?php

declare(strict_types=1);

namespace App\Enum;

enum ErrorCode: string
{
    // 400
    case INVALID_JSON_BODY = 'errors.invalid_json_body';
    case MISSING_CREDENTIALS = 'errors.missing_credentials';
    case INVALID_EMAIL_FORMAT = 'errors.invalid_email_format';

    // 401
    case AUTHENTICATION_FAILED = 'errors.authentication_failed';
    case NO_REFRESH_TOKEN = 'errors.no_refresh_token';
    case INVALID_REFRESH_TOKEN = 'errors.invalid_refresh_token';
    case NO_ACTIVE_SESSION = 'errors.no_active_session';

    // 429
    case TOO_MANY_REQUESTS = 'errors.too_many_requests';
    case TOO_MANY_LOGIN_ATTEMPTS = 'errors.too_many_login_attempts';

    // 500
    case INTERNAL_ERROR = 'errors.internal_error';
}
