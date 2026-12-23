<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItems, PostSubscriptionSchedulesBodyPhasesItemDiscounts,
    PostSubscriptionSchedulesBodyPhasesItemItems, StringMap
};
use \StripeSDK\Enums\{BillingCycleAnchor2, CollectionMethod, ProrationBehavior};

final class PostSubscriptionSchedulesBodyPhasesItem extends DTO
{
    public PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItems $add_invoice_items;

    public float $application_fee_percent;

    public PostSubscriptionSchedulesBodyPhasesItemAutomaticTax $automatic_tax;

    public BillingCycleAnchor2 $billing_cycle_anchor;

    public string|PostSubscriptionSchedulesBodyPhasesItemBillingThresholdsOption1 $billing_thresholds;

    public CollectionMethod $collection_method;

    public string $currency;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostSubscriptionSchedulesBodyPhasesItemDiscounts|string $discounts;

    public PostSubscriptionSchedulesBodyPhasesItemDuration $duration;

    public int $end_date;

    public PostSubscriptionSchedulesBodyPhasesItemInvoiceSettings $invoice_settings;

    #[Required]
    public PostSubscriptionSchedulesBodyPhasesItemItems $items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public ProrationBehavior $proration_behavior;

    public PostSubscriptionSchedulesBodyPhasesItemTransferData $transfer_data;

    public bool $trial;

    public int $trial_end;
}
