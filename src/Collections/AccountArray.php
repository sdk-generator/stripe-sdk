<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Account> */
final class AccountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Account::class;
}
