<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Account;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Account\RequirementsAlternative> */
final class RequirementsAlternativeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Account\RequirementsAlternative::class;
}
