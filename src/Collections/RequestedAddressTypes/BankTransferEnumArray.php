<?php

declare(strict_types=1);

namespace StripeSDK\Collections\RequestedAddressTypes;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\RequestedAddressTypes\BankTransferEnum> */
final class BankTransferEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\RequestedAddressTypes\BankTransferEnum::class;
}
