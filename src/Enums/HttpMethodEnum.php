<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The HTTP method used to call the destination endpoint.
 *
 * Used by:
 * - forwarded_request_details.Http_method
 */
enum HttpMethodEnum: string
{
    case POST = 'POST';
}
