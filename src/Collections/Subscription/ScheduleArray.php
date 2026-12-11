<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Subscription;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Subscription\Schedule> */
final class ScheduleArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Subscription\Schedule::class;
}
