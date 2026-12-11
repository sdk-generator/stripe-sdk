<?php

declare(strict_types=1);

namespace StripeSDK\Collections\ThreeDSecure;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ThreeDSecure\Authentication> */
final class AuthenticationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ThreeDSecure\Authentication::class;
}
