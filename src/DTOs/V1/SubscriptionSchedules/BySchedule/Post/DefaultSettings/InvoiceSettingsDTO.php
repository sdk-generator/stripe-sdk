<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;

/**
 * subscription_schedule_default_settings_param
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\TaxIdsDTO $account_tax_ids;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\CustomFieldsDTO $custom_fields;
    public int $days_until_due;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\SettingsDescriptionDTO $description;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\SettingsFooterDTO $footer;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\SettingsIssuerDTO $issuer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'days_until_due' => is_int($value) ? $this->days_until_due = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
