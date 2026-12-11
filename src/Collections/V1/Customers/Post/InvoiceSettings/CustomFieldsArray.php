<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\Post\InvoiceSettings;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Customers\Post\InvoiceSettings\CustomFieldsDTO> */
final class CustomFieldsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Customers\Post\InvoiceSettings\CustomFieldsDTO::class;
}
