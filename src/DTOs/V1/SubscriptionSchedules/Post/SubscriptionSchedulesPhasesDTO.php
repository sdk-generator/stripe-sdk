<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post;

/**
 * phase_configuration_params
 */
final class SubscriptionSchedulesPhasesDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
    ];

    protected const array VALIDATION = [
        'default_payment_method' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Collections\V1\SubscriptionSchedules\Post\PhasesItem\InvoiceItemsCollection $add_invoice_items;
    public float $application_fee_percent;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\AutomaticTaxDTO $automatic_tax;
    public \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PhasesItem\CycleAnchorEnum $billing_cycle_anchor;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\BillingThresholdsDTO $billing_thresholds;
    public \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PhasesItem\CollectionMethodEnum $collection_method;
    /**
     * Format: currency
     */
    public string $currency;
    public string $default_payment_method {
        set {
            $this->assigning('default_payment_method', $value);
            $this->default_payment_method = $value;
        }
    }
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\TaxRatesDTO $default_tax_rates;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\PhasesItemDescriptionDTO $description;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\PhasesItemDiscountsDTO $discounts;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\PhasesItemDurationDTO $duration;
    /**
     * Format: unix-time
     */
    public int $end_date;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\InvoiceSettingsDTO $invoice_settings;
    public \StripeSDK\Collections\V1\SubscriptionSchedules\Post\PhasesItem\PhasesItemItemsCollection $items;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\PhasesItemMetadataMap $metadata;
    public string $on_behalf_of;
    public \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PhasesItem\ProrationBehaviorEnum $proration_behavior;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PhasesItem\TransferDataDTO $transfer_data;
    public bool $trial;
    /**
     * Format: unix-time
     */
    public int $trial_end;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'application_fee_percent' => is_float($value) ? $this->application_fee_percent = $value : parent::assignMember($name, $value),
            'billing_cycle_anchor' => is_string($value) ? $this->billing_cycle_anchor = \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PhasesItem\CycleAnchorEnum::from($value) : parent::assignMember($name, $value),
            'collection_method' => is_string($value) ? $this->collection_method = \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PhasesItem\CollectionMethodEnum::from($value) : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'default_payment_method' => is_string($value) ? $this->default_payment_method = $value : parent::assignMember($name, $value),
            'end_date' => is_int($value) ? $this->end_date = $value : parent::assignMember($name, $value),
            'on_behalf_of' => is_string($value) ? $this->on_behalf_of = $value : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PhasesItem\ProrationBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'trial' => is_bool($value) ? $this->trial = $value : parent::assignMember($name, $value),
            'trial_end' => is_int($value) ? $this->trial_end = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
