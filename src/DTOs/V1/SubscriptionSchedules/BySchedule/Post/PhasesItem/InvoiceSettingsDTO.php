<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PhasesItem;

/**
 * schedule_phase_invoice_settings
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PhasesItem\InvoiceSettings\TaxIdsDTO $account_tax_ids;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PhasesItem\InvoiceSettings\CustomFieldsDTO $custom_fields;
    public int $days_until_due;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PhasesItem\InvoiceSettings\SettingsDescriptionDTO $description;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PhasesItem\InvoiceSettings\SettingsFooterDTO $footer;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PhasesItem\InvoiceSettings\SettingsIssuerDTO $issuer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'days_until_due' => is_int($value) ? $this->days_until_due = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
