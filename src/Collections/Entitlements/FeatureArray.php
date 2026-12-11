<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Entitlements;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Entitlements\Feature> */
final class FeatureArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Entitlements\Feature::class;
}
