<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\ByInvoice\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\CustomFieldsDTO> */
final class CustomFieldsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\CustomFieldsDTO::class;
}
