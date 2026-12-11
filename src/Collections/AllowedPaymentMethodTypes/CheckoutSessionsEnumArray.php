<?php

declare(strict_types=1);

namespace StripeSDK\Collections\AllowedPaymentMethodTypes;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\AllowedPaymentMethodTypes\CheckoutSessionsEnum> */
final class CheckoutSessionsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\AllowedPaymentMethodTypes\CheckoutSessionsEnum::class;
}
