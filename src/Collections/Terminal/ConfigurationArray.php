<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Terminal;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Terminal\Configuration> */
final class ConfigurationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Terminal\Configuration::class;
}
