<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\PastDueEnum> */
final class PastDueEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\PastDueEnum::class;
}
