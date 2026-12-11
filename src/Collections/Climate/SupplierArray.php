<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Climate;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Climate\Supplier> */
final class SupplierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Climate\Supplier::class;
}
