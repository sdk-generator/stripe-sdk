<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItems,
    PostSubscriptionSchedulesScheduleBodyPhasesItemDiscounts, PostSubscriptionSchedulesScheduleBodyPhasesItemItems,
    StringMap
};
use \StripeSDK\Enums\{BillingCycleAnchor2, CollectionMethod, ProrationBehavior};

final class PostSubscriptionSchedulesScheduleBodyPhasesItem extends DTO
{
    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItems $add_invoice_items;

    public float $application_fee_percent;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemAutomaticTax $automatic_tax;

    public BillingCycleAnchor2 $billing_cycle_anchor;

    public string|PostSubscriptionSchedulesScheduleBodyPhasesItemBillingThresholdsOption1 $billing_thresholds;

    public CollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemDiscounts|string $discounts;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemDuration $duration;

    public int|string $end_date;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemInvoiceSettings $invoice_settings;

    #[Required]
    public PostSubscriptionSchedulesScheduleBodyPhasesItemItems $items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public ProrationBehavior $proration_behavior;

    public int|string $start_date;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemTransferData $transfer_data;

    public bool $trial;

    public int|string $trial_end;
}
