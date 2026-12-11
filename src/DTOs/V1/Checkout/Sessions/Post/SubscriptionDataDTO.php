<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

/**
 * subscription_data_params
 *
 * A subset of parameters to be passed to subscription creation for Checkout Sessions in `subscription` mode.
 */
final class SubscriptionDataDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 500,
        ],
    ];

    public float $application_fee_percent;
    /**
     * Format: unix-time
     */
    public int $billing_cycle_anchor;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\AnchorConfigDTO $billing_cycle_anchor_config;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\BillingModeDTO $billing_mode;
    public \StripeSDK\Collections\StringMaxLength5000Array $default_tax_rates;
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\InvoiceSettingsDTO $invoice_settings;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\DataMetadataMap $metadata;
    public string $on_behalf_of;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\InvoiceIntervalDTO $pending_invoice_item_interval;
    public \StripeSDK\Enums\ProrationBehavior\SubscriptionDataEnum $proration_behavior;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\TransferDataDTO $transfer_data;
    /**
     * Format: unix-time
     */
    public int $trial_end;
    public int $trial_period_days;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\TrialSettingsDTO $trial_settings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'application_fee_percent' => is_float($value) ? $this->application_fee_percent = $value : parent::assignMember($name, $value),
            'billing_cycle_anchor' => is_int($value) ? $this->billing_cycle_anchor = $value : parent::assignMember($name, $value),
            'default_tax_rates' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->default_tax_rates = $list : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\DataMetadataMap($value) : parent::assignMember($name, $value),
            'on_behalf_of' => is_string($value) ? $this->on_behalf_of = $value : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\ProrationBehavior\SubscriptionDataEnum::from($value) : parent::assignMember($name, $value),
            'trial_end' => is_int($value) ? $this->trial_end = $value : parent::assignMember($name, $value),
            'trial_period_days' => is_int($value) ? $this->trial_period_days = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
