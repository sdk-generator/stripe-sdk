<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_webhook_endpoint.Object
 * - webhook_endpoint.Object
 */
enum WebhookEndpointEnum: string
{
    case WebhookEndpoint = 'webhook_endpoint';
}
