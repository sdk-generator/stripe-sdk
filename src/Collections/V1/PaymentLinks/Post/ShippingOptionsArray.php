<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\PaymentLinks\Post\ShippingOptionsDTO> */
final class ShippingOptionsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\PaymentLinks\Post\ShippingOptionsDTO::class;
}
