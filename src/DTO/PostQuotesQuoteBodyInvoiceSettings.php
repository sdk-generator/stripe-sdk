<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostQuotesQuoteBodyInvoiceSettingsCustomFields;

final class PostQuotesQuoteBodyInvoiceSettings extends DTO
{
    public PostQuotesQuoteBodyInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public PostQuotesQuoteBodyInvoiceSettingsIssuer $issuer;
}
