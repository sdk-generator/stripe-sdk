<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\BySession\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsDTO> */
final class LineItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsDTO::class;
}
