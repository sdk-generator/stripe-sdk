<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataCustomFields, StringMap};
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\Issuer;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\RenderingOptions\Option1;

final class InvoiceData extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataCustomFields|string $custom_fields;

    #[Length(max: 1500)]
    public string $description;

    #[Length(max: 5000)]
    public string $footer;

    public Issuer $issuer;

    public string|stdClass $metadata;

    public string|Option1 $rendering_options;
}
