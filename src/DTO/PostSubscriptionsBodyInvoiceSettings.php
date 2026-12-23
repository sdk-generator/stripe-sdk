<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionsBodyInvoiceSettingsCustomFields, StringMap};

final class PostSubscriptionsBodyInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public PostSubscriptionsBodyInvoiceSettingsCustomFields|string $custom_fields;

    #[Length(max: 1500)]
    public string $description;

    #[Length(max: 5000)]
    public string $footer;

    public PostSubscriptionsBodyInvoiceSettingsIssuer $issuer;
}
