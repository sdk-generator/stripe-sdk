<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataCustomFields, StringMap};

final class PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceData extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataCustomFields|string $custom_fields;

    #[Length(max: 1500)]
    public string $description;

    #[Length(max: 5000)]
    public string $footer;

    public PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataIssuer $issuer;

    public string|stdClass $metadata;

    public string|PostPaymentLinksPaymentLinkBodyInvoiceCreationInvoiceDataRenderingOptionsOption1 $rendering_options;
}
