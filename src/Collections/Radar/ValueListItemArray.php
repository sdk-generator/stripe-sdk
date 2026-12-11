<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Radar;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Radar\ValueListItem> */
final class ValueListItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Radar\ValueListItem::class;
}
