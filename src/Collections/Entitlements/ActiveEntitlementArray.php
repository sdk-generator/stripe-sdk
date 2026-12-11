<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Entitlements;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Entitlements\ActiveEntitlement> */
final class ActiveEntitlementArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Entitlements\ActiveEntitlement::class;
}
