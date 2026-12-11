<?php

declare(strict_types=1);

namespace StripeSDK\Collections\BankConnectionsResource;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\BankConnectionsResource\AccountNumberDetails> */
final class AccountNumberDetailsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\BankConnectionsResource\AccountNumberDetails::class;
}
