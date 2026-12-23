<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostQuotesBodyInvoiceSettingsCustomFields;
use \StripeSDK\DTOs\V1\Quotes\Post\InvoiceSettings\Issuer;

final class InvoiceSettings extends DTO
{
    public PostQuotesBodyInvoiceSettingsCustomFields|string $custom_fields;

    public int $days_until_due;

    public string $description;

    public string $footer;

    public Issuer $issuer;
}
