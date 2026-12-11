<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Refund> */
final class RefundArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Refund::class;
}
