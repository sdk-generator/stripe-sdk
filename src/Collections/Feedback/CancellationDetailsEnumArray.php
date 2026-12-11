<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Feedback;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\Feedback\CancellationDetailsEnum> */
final class CancellationDetailsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\Feedback\CancellationDetailsEnum::class;
}
