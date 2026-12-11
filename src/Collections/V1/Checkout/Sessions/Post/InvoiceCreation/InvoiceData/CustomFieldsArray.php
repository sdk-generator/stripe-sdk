<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\CustomFieldsDTO> */
final class CustomFieldsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\CustomFieldsDTO::class;
}
