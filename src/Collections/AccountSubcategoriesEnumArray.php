<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\AccountSubcategoriesEnum> */
final class AccountSubcategoriesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\AccountSubcategoriesEnum::class;
}
