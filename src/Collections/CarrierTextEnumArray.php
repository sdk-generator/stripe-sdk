<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\CarrierTextEnum> */
final class CarrierTextEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\CarrierTextEnum::class;
}
