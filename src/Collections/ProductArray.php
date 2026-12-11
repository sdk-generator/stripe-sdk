<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Product> */
final class ProductArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Product::class;
}
