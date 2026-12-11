<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\TaxRate> */
final class TaxRateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\TaxRate::class;
}
