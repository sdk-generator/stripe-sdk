<?php

declare(strict_types=1);

namespace StripeSDK\Collections\InvoicesResource;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\InvoicesResource\InvoiceTaxId> */
final class InvoiceTaxIdArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\InvoicesResource\InvoiceTaxId::class;
}
