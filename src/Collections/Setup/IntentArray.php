<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Setup;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Setup\Intent> */
final class IntentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Setup\Intent::class;
}
