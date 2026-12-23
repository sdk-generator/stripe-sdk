<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostPaymentLinksBodyInvoiceCreationInvoiceDataCustomFields, StringMap};

final class PostPaymentLinksBodyInvoiceCreationInvoiceData extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostPaymentLinksBodyInvoiceCreationInvoiceDataCustomFields|string $custom_fields;

    #[Length(max: 1500)]
    public string $description;

    #[Length(max: 5000)]
    public string $footer;

    public PostPaymentLinksBodyInvoiceCreationInvoiceDataIssuer $issuer;

    public string|stdClass $metadata;

    public string|PostPaymentLinksBodyInvoiceCreationInvoiceDataRenderingOptionsOption1 $rendering_options;
}
