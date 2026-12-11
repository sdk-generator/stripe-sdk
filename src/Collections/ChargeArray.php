<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Charge> */
final class ChargeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Charge::class;
}
