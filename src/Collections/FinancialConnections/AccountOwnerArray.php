<?php

declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\FinancialConnections\AccountOwner> */
final class AccountOwnerArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\FinancialConnections\AccountOwner::class;
}
