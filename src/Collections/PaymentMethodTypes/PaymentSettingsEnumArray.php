<?php

declare(strict_types=1);

namespace StripeSDK\Collections\PaymentMethodTypes;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\PaymentMethodTypes\PaymentSettingsEnum> */
final class PaymentSettingsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\PaymentMethodTypes\PaymentSettingsEnum::class;
}
