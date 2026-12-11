<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Subscription;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Subscription\ScheduleConfigurationItem> */
final class ScheduleConfigurationItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Subscription\ScheduleConfigurationItem::class;
}
