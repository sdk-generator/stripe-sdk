<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\FrozenFieldsEnum> */
final class FrozenFieldsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\FrozenFieldsEnum::class;
}
