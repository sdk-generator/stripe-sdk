<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Checkout\Sessions\Post\ShippingOptionsDTO> */
final class ShippingOptionsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Checkout\Sessions\Post\ShippingOptionsDTO::class;
}
