<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\EnabledEventsEnum> */
final class EnabledEventsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\EnabledEventsEnum::class;
}
