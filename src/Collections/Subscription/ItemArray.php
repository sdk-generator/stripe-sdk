<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Subscription;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Subscription\Item> */
final class ItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Subscription\Item::class;
}
