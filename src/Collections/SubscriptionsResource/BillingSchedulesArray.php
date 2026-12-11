<?php

declare(strict_types=1);

namespace StripeSDK\Collections\SubscriptionsResource;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\SubscriptionsResource\BillingSchedules> */
final class BillingSchedulesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\SubscriptionsResource\BillingSchedules::class;
}
