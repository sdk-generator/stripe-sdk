<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Subscription;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Subscription\DiscountsDTO> */
final class DiscountsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Subscription\DiscountsDTO::class;
}
