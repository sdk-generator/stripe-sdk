<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\FundingTypesBlockedEnum> */
final class FundingTypesBlockedEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\FundingTypesBlockedEnum::class;
}
