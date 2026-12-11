<?php

declare(strict_types=1);

namespace StripeSDK\Collections\AccountType;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\AccountType\BankAccountEnum> */
final class BankAccountEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\AccountType\BankAccountEnum::class;
}
