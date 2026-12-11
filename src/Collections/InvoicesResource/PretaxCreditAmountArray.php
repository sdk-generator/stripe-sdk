<?php

declare(strict_types=1);

namespace StripeSDK\Collections\InvoicesResource;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\InvoicesResource\PretaxCreditAmount> */
final class PretaxCreditAmountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\InvoicesResource\PretaxCreditAmount::class;
}
