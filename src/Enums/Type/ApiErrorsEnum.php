<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of error returned. One of `api_error`, `card_error`, `idempotency_error`, or `invalid_request_error`
 *
 * Used by:
 * - api_errors.Type
 */
enum ApiErrorsEnum: string
{
    case ApiError = 'api_error';
    case CardError = 'card_error';
    case IdempotencyError = 'idempotency_error';
    case InvalidRequestError = 'invalid_request_error';
}
