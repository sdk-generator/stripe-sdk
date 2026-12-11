<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ShippingRate> */
final class ShippingRateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ShippingRate::class;
}
