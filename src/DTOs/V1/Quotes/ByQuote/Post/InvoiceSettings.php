<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostQuotesQuoteBodyInvoiceSettingsCustomFields;
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\Issuer;

final class InvoiceSettings extends DTO
{
    public PostQuotesQuoteBodyInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public Issuer $issuer;
}
