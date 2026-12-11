<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Price> */
final class PriceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Price::class;
}
