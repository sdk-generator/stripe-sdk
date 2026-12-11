<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Balance;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Balance\Transaction> */
final class TransactionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Balance\Transaction::class;
}
