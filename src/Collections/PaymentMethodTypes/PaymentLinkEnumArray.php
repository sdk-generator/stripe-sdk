<?php

declare(strict_types=1);

namespace StripeSDK\Collections\PaymentMethodTypes;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\PaymentMethodTypes\PaymentLinkEnum> */
final class PaymentLinkEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\PaymentMethodTypes\PaymentLinkEnum::class;
}
