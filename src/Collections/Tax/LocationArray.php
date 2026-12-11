<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Tax;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Tax\Location> */
final class LocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Tax\Location::class;
}
