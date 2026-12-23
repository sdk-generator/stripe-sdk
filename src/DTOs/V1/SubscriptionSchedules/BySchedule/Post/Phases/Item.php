<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItems,
    PostSubscriptionSchedulesScheduleBodyPhasesItemDiscounts, PostSubscriptionSchedulesScheduleBodyPhasesItemItems,
    StringMap
};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\{
    AutomaticTax, Duration, InvoiceSettings, TransferData
};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\BillingThresholds\Option1;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\Phases\{
    ItemBillingCycleAnchor, ItemCollectionMethod, ItemProrationBehavior
};

final class Item extends DTO
{
    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItems $add_invoice_items;

    public float $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public ItemBillingCycleAnchor $billing_cycle_anchor;

    public string|Option1 $billing_thresholds;

    public ItemCollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemDiscounts|string $discounts;

    public Duration $duration;

    public int|string $end_date;

    public InvoiceSettings $invoice_settings;

    #[Required]
    public PostSubscriptionSchedulesScheduleBodyPhasesItemItems $items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public ItemProrationBehavior $proration_behavior;

    public int|string $start_date;

    public TransferData $transfer_data;

    public bool $trial;

    public int|string $trial_end;
}
