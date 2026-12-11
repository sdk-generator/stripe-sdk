<?php

declare(strict_types=1);

namespace StripeSDK\Collections\LineItems;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\LineItems\TaxAmount> */
final class TaxAmountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\LineItems\TaxAmount::class;
}
