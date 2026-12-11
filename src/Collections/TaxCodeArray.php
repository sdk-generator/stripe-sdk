<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\TaxCode> */
final class TaxCodeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\TaxCode::class;
}
