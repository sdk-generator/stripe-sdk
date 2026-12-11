<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\RaceEnum> */
final class RaceEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\RaceEnum::class;
}
