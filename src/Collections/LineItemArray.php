<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\LineItem> */
final class LineItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\LineItem::class;
}
