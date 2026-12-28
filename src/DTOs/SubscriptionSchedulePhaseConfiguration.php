<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    StackableDiscountWithDiscountSettingsAndDiscountEndArray, StringMap, SubscriptionScheduleAddInvoiceItemArray,
    SubscriptionScheduleConfigurationItemArray, TaxRateArray
};
use \StripeSDK\Enums\{
    InvoiceCollectionMethod, PortalSubscriptionCancelProrationBehavior,
    SubscriptionSchedulePhaseConfigurationBillingCycleAnchor
};

final class SubscriptionSchedulePhaseConfiguration extends DTO
{
    #[Required]
    public SubscriptionScheduleAddInvoiceItemArray $add_invoice_items;

    public ?float $application_fee_percent;

    public SchedulesPhaseAutomaticTax $automatic_tax;

    public ?SubscriptionSchedulePhaseConfigurationBillingCycleAnchor $billing_cycle_anchor;

    public ?SubscriptionBillingThresholds $billing_thresholds;

    public ?InvoiceCollectionMethod $collection_method;

    #[Required]
    public string $currency;

    public string|PaymentMethod|null $default_payment_method;

    public ?TaxRateArray $default_tax_rates;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public StackableDiscountWithDiscountSettingsAndDiscountEndArray $discounts;

    #[Required]
    public int $end_date;

    public ?InvoiceSettingSubscriptionSchedulePhaseSetting $invoice_settings;

    #[Required]
    public SubscriptionScheduleConfigurationItemArray $items;

    public ?StringMap $metadata;

    public string|Account|null $on_behalf_of;

    #[Required]
    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    #[Required]
    public int $start_date;

    public ?SubscriptionTransferData $transfer_data;

    public bool $trial;

    public ?int $trial_end;
}
