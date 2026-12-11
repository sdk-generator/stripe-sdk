<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Apps;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Apps\Secret> */
final class SecretArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Apps\Secret::class;
}
