<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Balance;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Balance\Amount> */
final class AmountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Balance\Amount::class;
}
