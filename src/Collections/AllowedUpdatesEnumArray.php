<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\AllowedUpdatesEnum> */
final class AllowedUpdatesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\AllowedUpdatesEnum::class;
}
