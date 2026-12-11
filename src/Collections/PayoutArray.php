<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Payout> */
final class PayoutArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Payout::class;
}
