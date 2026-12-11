<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\FlowDirectionsEnum> */
final class FlowDirectionsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\FlowDirectionsEnum::class;
}
