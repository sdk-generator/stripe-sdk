<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\CountrySpec> */
final class CountrySpecArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\CountrySpec::class;
}
