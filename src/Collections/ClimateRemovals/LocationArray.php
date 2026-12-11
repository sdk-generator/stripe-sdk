<?php

declare(strict_types=1);

namespace StripeSDK\Collections\ClimateRemovals;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ClimateRemovals\Location> */
final class LocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ClimateRemovals\Location::class;
}
