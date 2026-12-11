<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoice;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoice\TaxIdsDTO> */
final class TaxIdsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoice\TaxIdsDTO::class;
}
