<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Checkout;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Checkout\Session> */
final class SessionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Checkout\Session::class;
}
