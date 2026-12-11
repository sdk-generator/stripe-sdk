<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Billing\CreditGrant> */
final class CreditGrantArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Billing\CreditGrant::class;
}
