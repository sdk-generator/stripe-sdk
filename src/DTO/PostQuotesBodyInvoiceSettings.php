<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostQuotesBodyInvoiceSettingsCustomFields;

final class PostQuotesBodyInvoiceSettings extends DTO
{
    public PostQuotesBodyInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public PostQuotesBodyInvoiceSettingsIssuer $issuer;
}
