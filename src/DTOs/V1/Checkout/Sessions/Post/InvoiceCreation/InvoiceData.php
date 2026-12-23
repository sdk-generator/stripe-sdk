<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCheckoutSessionsBodyInvoiceCreationInvoiceDataCustomFields, StringMap};
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\Issuer;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\RenderingOptions\Option1;

final class InvoiceData extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostCheckoutSessionsBodyInvoiceCreationInvoiceDataCustomFields|string $custom_fields;

    #[Length(max: 1500)]
    public string $description;

    #[Length(max: 5000)]
    public string $footer;

    public Issuer $issuer;

    public StringMap $metadata;

    public string|Option1 $rendering_options;
}
