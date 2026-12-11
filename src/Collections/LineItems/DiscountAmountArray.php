<?php

declare(strict_types=1);

namespace StripeSDK\Collections\LineItems;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\LineItems\DiscountAmount> */
final class DiscountAmountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\LineItems\DiscountAmount::class;
}
