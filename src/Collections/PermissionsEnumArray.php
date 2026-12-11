<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\PermissionsEnum> */
final class PermissionsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\PermissionsEnum::class;
}
