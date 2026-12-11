<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Terminal;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Terminal\Location> */
final class LocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Terminal\Location::class;
}
