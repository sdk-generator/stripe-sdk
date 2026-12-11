<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post;

/**
 * default_settings_params
 *
 * Object representing the subscription schedule's default settings.
 */
final class DefaultSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'default_payment_method' => [
            'maxLength' => 5000,
        ],
        'description' => [
            'maxLength' => 500,
        ],
    ];

    public float $application_fee_percent;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\AutomaticTaxDTO $automatic_tax;
    public \StripeSDK\Enums\BillingCycleAnchor\PhaseConfigurationEnum $billing_cycle_anchor;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\BillingThresholdsDTO|\SDKGenerator\Runtime\Clear $billing_thresholds;
    public \StripeSDK\Enums\CollectionMethod\InvoiceEnum $collection_method;
    public string $default_payment_method {
        set {
            $this->assigning('default_payment_method', $value);
            $this->default_payment_method = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettingsDTO $invoice_settings;
    public string|\SDKGenerator\Runtime\Clear $on_behalf_of;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\TransferDataDTO|\SDKGenerator\Runtime\Clear $transfer_data;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'application_fee_percent' => is_float($value) ? $this->application_fee_percent = $value : parent::assignMember($name, $value),
            'billing_cycle_anchor' => is_string($value) ? $this->billing_cycle_anchor = \StripeSDK\Enums\BillingCycleAnchor\PhaseConfigurationEnum::from($value) : parent::assignMember($name, $value),
            'collection_method' => is_string($value) ? $this->collection_method = \StripeSDK\Enums\CollectionMethod\InvoiceEnum::from($value) : parent::assignMember($name, $value),
            'default_payment_method' => is_string($value) ? $this->default_payment_method = $value : parent::assignMember($name, $value),
            'description' => $value === '' ? $this->description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->description = $value : parent::assignMember($name, $value)),
            'on_behalf_of' => $value === '' ? $this->on_behalf_of = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->on_behalf_of = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
