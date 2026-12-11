<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Payment\MethodConfiguration> */
final class MethodConfigurationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Payment\MethodConfiguration::class;
}
