<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoice;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoice\ItemThresholdReason> */
final class ItemThresholdReasonArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoice\ItemThresholdReason::class;
}
