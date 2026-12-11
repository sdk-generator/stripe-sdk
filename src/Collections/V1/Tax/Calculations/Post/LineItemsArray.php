<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Tax\Calculations\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Tax\Calculations\Post\LineItemsDTO> */
final class LineItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Tax\Calculations\Post\LineItemsDTO::class;
}
