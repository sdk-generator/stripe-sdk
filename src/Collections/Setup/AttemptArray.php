<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Setup;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Setup\Attempt> */
final class AttemptArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Setup\Attempt::class;
}
