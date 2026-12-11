<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoice;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoice\DiscountsDTO> */
final class DiscountsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoice\DiscountsDTO::class;
}
