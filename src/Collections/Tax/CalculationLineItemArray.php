<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Tax;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Tax\CalculationLineItem> */
final class CalculationLineItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Tax\CalculationLineItem::class;
}
