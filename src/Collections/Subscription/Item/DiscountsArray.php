<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Subscription\Item;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Subscription\Item\DiscountsDTO> */
final class DiscountsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Subscription\Item\DiscountsDTO::class;
}
