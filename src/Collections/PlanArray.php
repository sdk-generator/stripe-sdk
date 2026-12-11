<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Plan> */
final class PlanArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Plan::class;
}
