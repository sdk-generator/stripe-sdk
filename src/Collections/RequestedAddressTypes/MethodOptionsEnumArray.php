<?php

declare(strict_types=1);

namespace StripeSDK\Collections\RequestedAddressTypes;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\RequestedAddressTypes\MethodOptionsEnum> */
final class MethodOptionsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\RequestedAddressTypes\MethodOptionsEnum::class;
}
