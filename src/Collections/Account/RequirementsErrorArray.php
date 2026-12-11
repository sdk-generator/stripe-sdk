<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Account;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Account\RequirementsError> */
final class RequirementsErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Account\RequirementsError::class;
}
