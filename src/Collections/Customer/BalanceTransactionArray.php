<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Customer;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Customer\BalanceTransaction> */
final class BalanceTransactionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Customer\BalanceTransaction::class;
}
