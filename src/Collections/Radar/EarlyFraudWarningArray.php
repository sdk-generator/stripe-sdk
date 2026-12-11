<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Radar;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Radar\EarlyFraudWarning> */
final class EarlyFraudWarningArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Radar\EarlyFraudWarning::class;
}
