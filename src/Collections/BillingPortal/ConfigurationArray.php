<?php

declare(strict_types=1);

namespace StripeSDK\Collections\BillingPortal;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\BillingPortal\Configuration> */
final class ConfigurationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\BillingPortal\Configuration::class;
}
