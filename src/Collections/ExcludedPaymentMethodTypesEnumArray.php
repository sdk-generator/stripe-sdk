<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\ExcludedPaymentMethodTypesEnum> */
final class ExcludedPaymentMethodTypesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\ExcludedPaymentMethodTypesEnum::class;
}
