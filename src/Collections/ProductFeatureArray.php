<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ProductFeature> */
final class ProductFeatureArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ProductFeature::class;
}
