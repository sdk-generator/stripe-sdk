<?php

declare(strict_types=1);

namespace StripeSDK\Collections\AllowedPaymentMethodTypes;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\AllowedPaymentMethodTypes\PaymentIntentEnum> */
final class PaymentIntentEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\AllowedPaymentMethodTypes\PaymentIntentEnum::class;
}
