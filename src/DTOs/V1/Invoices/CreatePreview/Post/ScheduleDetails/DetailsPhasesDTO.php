<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails;

/**
 * phase_configuration_params
 */
final class DetailsPhasesDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'items',
    ];

    protected const array VALIDATION = [
        'default_payment_method' => [
            'maxLength' => 5000,
        ],
        'description' => [
            'maxLength' => 500,
        ],
    ];

    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\InvoiceItemsArray $add_invoice_items;
    public float $application_fee_percent;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AutomaticTaxDTO $automatic_tax;
    public \StripeSDK\Enums\BillingCycleAnchor\PhaseConfigurationEnum $billing_cycle_anchor;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\BillingThresholdsDTO|\SDKGenerator\Runtime\Clear $billing_thresholds;
    public \StripeSDK\Enums\CollectionMethod\InvoiceEnum $collection_method;
    public string $default_payment_method {
        set {
            $this->assigning('default_payment_method', $value);
            $this->default_payment_method = $value;
        }
    }
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $default_tax_rates;
    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\PhasesItemDiscountsArray|\SDKGenerator\Runtime\Clear $discounts;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\PhasesItemDurationDTO $duration;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\EndDateDTO $end_date;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\InvoiceSettingsDTO $invoice_settings;
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\PhasesItemItemsArray $items;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\PhasesItemMetadataMap $metadata;
    public string $on_behalf_of;
    public \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum $proration_behavior;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\StartDateDTO $start_date;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\TransferDataDTO $transfer_data;
    public bool $trial;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\TrialEndDTO $trial_end;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'application_fee_percent' => is_float($value) ? $this->application_fee_percent = $value : parent::assignMember($name, $value),
            'billing_cycle_anchor' => is_string($value) ? $this->billing_cycle_anchor = \StripeSDK\Enums\BillingCycleAnchor\PhaseConfigurationEnum::from($value) : parent::assignMember($name, $value),
            'collection_method' => is_string($value) ? $this->collection_method = \StripeSDK\Enums\CollectionMethod\InvoiceEnum::from($value) : parent::assignMember($name, $value),
            'default_payment_method' => is_string($value) ? $this->default_payment_method = $value : parent::assignMember($name, $value),
            'default_tax_rates' => $value === '' ? $this->default_tax_rates = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->default_tax_rates = $list : parent::assignMember($name, $value)),
            'description' => $value === '' ? $this->description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->description = $value : parent::assignMember($name, $value)),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\PhasesItemMetadataMap($value) : parent::assignMember($name, $value),
            'on_behalf_of' => is_string($value) ? $this->on_behalf_of = $value : parent::assignMember($name, $value),
            'proration_behavior' => is_string($value) ? $this->proration_behavior = \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum::from($value) : parent::assignMember($name, $value),
            'trial' => is_bool($value) ? $this->trial = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
