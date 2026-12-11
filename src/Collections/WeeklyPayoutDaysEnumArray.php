<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\WeeklyPayoutDaysEnum> */
final class WeeklyPayoutDaysEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\WeeklyPayoutDaysEnum::class;
}
