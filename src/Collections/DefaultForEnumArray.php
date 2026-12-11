<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\DefaultForEnum> */
final class DefaultForEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\DefaultForEnum::class;
}
