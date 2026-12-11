<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\SupportedPaymentMethodTypesEnum> */
final class SupportedPaymentMethodTypesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\SupportedPaymentMethodTypesEnum::class;
}
