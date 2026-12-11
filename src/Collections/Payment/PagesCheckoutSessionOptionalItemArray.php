<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Payment\PagesCheckoutSessionOptionalItem> */
final class PagesCheckoutSessionOptionalItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Payment\PagesCheckoutSessionOptionalItem::class;
}
