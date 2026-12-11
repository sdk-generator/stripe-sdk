<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Review> */
final class ReviewArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Review::class;
}
