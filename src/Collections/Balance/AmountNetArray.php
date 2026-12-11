<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Balance;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Balance\AmountNet> */
final class AmountNetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Balance\AmountNet::class;
}
