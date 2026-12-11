<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoiceitem> */
final class InvoiceitemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoiceitem::class;
}
