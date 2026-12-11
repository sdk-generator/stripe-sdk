<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\SupportedNetworksEnum> */
final class SupportedNetworksEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\SupportedNetworksEnum::class;
}
