<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Quote;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Quote\TaxRatesDTO> */
final class TaxRatesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Quote\TaxRatesDTO::class;
}
