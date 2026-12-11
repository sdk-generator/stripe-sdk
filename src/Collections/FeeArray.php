<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Fee> */
final class FeeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Fee::class;
}
