<?php

declare(strict_types=1);

namespace StripeSDK\Collections\LineItem;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\LineItem\DiscountsDTO> */
final class DiscountsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\LineItem\DiscountsDTO::class;
}
