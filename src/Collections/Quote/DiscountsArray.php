<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Quote;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Quote\DiscountsDTO> */
final class DiscountsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Quote\DiscountsDTO::class;
}
