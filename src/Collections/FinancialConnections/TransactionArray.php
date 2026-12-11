<?php

declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\FinancialConnections\Transaction> */
final class TransactionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\FinancialConnections\Transaction::class;
}
