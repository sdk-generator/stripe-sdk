<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    StringMap, SubscriptionSchedulePhaseConfigurationAddInvoiceItems,
    SubscriptionSchedulePhaseConfigurationDefaultTaxRates, SubscriptionSchedulePhaseConfigurationDiscounts,
    SubscriptionSchedulePhaseConfigurationItems
};
use \StripeSDK\Enums\{BillingCycleAnchor2, CollectionMethod, ProrationBehavior};

final class SubscriptionSchedulePhaseConfiguration extends DTO
{
    #[Required]
    public SubscriptionSchedulePhaseConfigurationAddInvoiceItems $add_invoice_items;

    public ?float $application_fee_percent;

    public SchedulesPhaseAutomaticTax $automatic_tax;

    public ?BillingCycleAnchor2 $billing_cycle_anchor;

    public ?SubscriptionBillingThresholds $billing_thresholds;

    public ?CollectionMethod $collection_method;

    #[Required]
    public string $currency;

    public string|PaymentMethod|null $default_payment_method;

    public ?SubscriptionSchedulePhaseConfigurationDefaultTaxRates $default_tax_rates;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public SubscriptionSchedulePhaseConfigurationDiscounts $discounts;

    #[Required]
    public int $end_date;

    public ?InvoiceSettingSubscriptionSchedulePhaseSetting $invoice_settings;

    #[Required]
    public SubscriptionSchedulePhaseConfigurationItems $items;

    public ?StringMap $metadata;

    public string|Account|null $on_behalf_of;

    #[Required]
    public ProrationBehavior $proration_behavior;

    #[Required]
    public int $start_date;

    public ?SubscriptionTransferData $transfer_data;

    public bool $trial;

    public ?int $trial_end;
}
