<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\PlanTier> */
final class PlanTierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\PlanTier::class;
}
