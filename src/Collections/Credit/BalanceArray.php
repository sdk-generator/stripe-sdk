<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Credit;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Credit\Balance> */
final class BalanceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Credit\Balance::class;
}
