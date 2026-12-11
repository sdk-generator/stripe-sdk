<?php

declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\FinancialConnections\Account> */
final class AccountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\FinancialConnections\Account::class;
}
