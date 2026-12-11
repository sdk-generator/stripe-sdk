<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\BrandsBlockedEnum> */
final class BrandsBlockedEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\BrandsBlockedEnum::class;
}
