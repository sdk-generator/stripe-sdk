<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\WebhookEndpoint> */
final class WebhookEndpointArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\WebhookEndpoint::class;
}
