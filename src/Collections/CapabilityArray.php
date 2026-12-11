<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Capability> */
final class CapabilityArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Capability::class;
}
