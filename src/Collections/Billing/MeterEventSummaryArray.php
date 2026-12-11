<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Billing\MeterEventSummary> */
final class MeterEventSummaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Billing\MeterEventSummary::class;
}
