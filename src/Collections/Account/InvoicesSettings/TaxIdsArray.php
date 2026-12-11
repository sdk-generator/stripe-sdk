<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Account\InvoicesSettings;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Account\InvoicesSettings\TaxIdsDTO> */
final class TaxIdsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Account\InvoicesSettings\TaxIdsDTO::class;
}
