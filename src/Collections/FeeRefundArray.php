<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\FeeRefund> */
final class FeeRefundArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\FeeRefund::class;
}
