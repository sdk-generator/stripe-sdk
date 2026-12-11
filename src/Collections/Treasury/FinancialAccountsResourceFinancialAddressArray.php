<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Treasury\FinancialAccountsResourceFinancialAddress> */
final class FinancialAccountsResourceFinancialAddressArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Treasury\FinancialAccountsResourceFinancialAddress::class;
}
