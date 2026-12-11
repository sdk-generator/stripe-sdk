<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimitsDTO> */
final class SpendingLimitsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimitsDTO::class;
}
