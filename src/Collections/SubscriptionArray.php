<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Subscription> */
final class SubscriptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Subscription::class;
}
