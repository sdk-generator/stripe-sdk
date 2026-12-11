<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Payment\IntentAmountDetailsLineItem> */
final class IntentAmountDetailsLineItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Payment\IntentAmountDetailsLineItem::class;
}
