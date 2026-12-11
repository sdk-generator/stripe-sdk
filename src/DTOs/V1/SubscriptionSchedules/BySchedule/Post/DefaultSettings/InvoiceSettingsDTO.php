<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;

/**
 * subscription_schedule_default_settings_param
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 1500,
        ],
        'footer' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $account_tax_ids;
    public \StripeSDK\Collections\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\CustomFieldsArray|\SDKGenerator\Runtime\Clear $custom_fields;
    public int $days_until_due;
    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $footer {
        set {
            $this->assigning('footer', $value);
            $this->footer = $value;
        }
    }
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\SettingsIssuerDTO $issuer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'account_tax_ids' => $value === '' ? $this->account_tax_ids = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->account_tax_ids = $list : parent::assignMember($name, $value)),
            'days_until_due' => is_int($value) ? $this->days_until_due = $value : parent::assignMember($name, $value),
            'description' => $value === '' ? $this->description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->description = $value : parent::assignMember($name, $value)),
            'footer' => $value === '' ? $this->footer = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->footer = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
