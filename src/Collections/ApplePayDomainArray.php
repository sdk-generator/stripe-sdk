<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ApplePayDomain> */
final class ApplePayDomainArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ApplePayDomain::class;
}
