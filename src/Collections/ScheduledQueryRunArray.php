<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ScheduledQueryRun> */
final class ScheduledQueryRunArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ScheduledQueryRun::class;
}
