<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\DisputeCategoriesEnum> */
final class DisputeCategoriesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\DisputeCategoriesEnum::class;
}
