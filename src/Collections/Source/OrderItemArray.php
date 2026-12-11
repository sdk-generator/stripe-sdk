<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Source;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Source\OrderItem> */
final class OrderItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Source\OrderItem::class;
}
