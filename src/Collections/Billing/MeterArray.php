<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Billing\Meter> */
final class MeterArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Billing\Meter::class;
}
