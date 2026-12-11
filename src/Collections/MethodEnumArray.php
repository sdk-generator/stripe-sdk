<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\MethodEnum> */
final class MethodEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\MethodEnum::class;
}
