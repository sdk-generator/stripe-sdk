<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post;

/**
 * quote_param
 *
 * All invoices will be billed using the specified settings.
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\CustomFieldsDTO $custom_fields;
    public int $days_until_due;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\SettingsDescriptionDTO $description;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\SettingsFooterDTO $footer;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\InvoiceSettings\SettingsIssuerDTO $issuer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'days_until_due' => is_int($value) ? $this->days_until_due = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
