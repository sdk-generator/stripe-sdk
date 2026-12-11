<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Transfer;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Transfer\Reversal> */
final class ReversalArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Transfer\Reversal::class;
}
