<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoiceitem;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoiceitem\DiscountsDTO> */
final class DiscountsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoiceitem\DiscountsDTO::class;
}
