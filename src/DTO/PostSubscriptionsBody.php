<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionsBodyAddInvoiceItems, PostSubscriptionsBodyBillingSchedules, PostSubscriptionsBodyDiscounts,
    PostSubscriptionsBodyItems, StringMap
};
use \StripeSDK\Enums\{CollectionMethod, PaymentBehavior2, ProrationBehavior};

final class PostSubscriptionsBody extends DTO
{
    public PostSubscriptionsBodyAddInvoiceItems $add_invoice_items;

    public float|string $application_fee_percent;

    public PostSubscriptionsBodyAutomaticTax $automatic_tax;

    public int $backdate_start_date;

    public int $billing_cycle_anchor;

    public PostSubscriptionsBodyBillingCycleAnchorConfig $billing_cycle_anchor_config;

    public PostSubscriptionsBodyBillingMode $billing_mode;

    public PostSubscriptionsBodyBillingSchedules $billing_schedules;

    public string|PostSubscriptionsBodyBillingThresholdsOption1 $billing_thresholds;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public CollectionMethod $collection_method;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    #[Length(max: 5000)]
    public string $default_source;

    public StringMap|string $default_tax_rates;

    #[Length(max: 500)]
    public string $description;

    public PostSubscriptionsBodyDiscounts|string $discounts;

    public StringMap $expand;

    public PostSubscriptionsBodyInvoiceSettings $invoice_settings;

    public PostSubscriptionsBodyItems $items;

    public string|stdClass $metadata;

    public bool $off_session;

    public string $on_behalf_of;

    public PaymentBehavior2 $payment_behavior;

    public PostSubscriptionsBodyPaymentSettings $payment_settings;

    public string|PostSubscriptionsBodyPendingInvoiceItemIntervalOption1 $pending_invoice_item_interval;

    public ProrationBehavior $proration_behavior;

    public PostSubscriptionsBodyTransferData $transfer_data;

    public string|int $trial_end;

    public bool $trial_from_plan;

    public int $trial_period_days;

    public PostSubscriptionsBodyTrialSettings $trial_settings;
}
