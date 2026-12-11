<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Billing\CreditGrantsResourceApplicablePrice> */
final class CreditGrantsResourceApplicablePriceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Billing\CreditGrantsResourceApplicablePrice::class;
}
