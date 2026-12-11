<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\PrefetchEnum> */
final class PrefetchEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\PrefetchEnum::class;
}
