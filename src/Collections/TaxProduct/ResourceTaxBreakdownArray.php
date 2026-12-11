<?php

declare(strict_types=1);

namespace StripeSDK\Collections\TaxProduct;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\TaxProduct\ResourceTaxBreakdown> */
final class ResourceTaxBreakdownArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\TaxProduct\ResourceTaxBreakdown::class;
}
