<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems,
    PostSubscriptionsSubscriptionExposedIdBodyBillingSchedules, PostSubscriptionsSubscriptionExposedIdBodyDiscounts,
    PostSubscriptionsSubscriptionExposedIdBodyItems, StringMap
};
use \StripeSDK\Enums\{CollectionMethod, PaymentBehavior2, ProrationBehavior};

final class PostSubscriptionsSubscriptionExposedIdBody extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems $add_invoice_items;

    public float|string $application_fee_percent;

    public PostSubscriptionsSubscriptionExposedIdBodyAutomaticTax $automatic_tax;

    public PostSubscriptionsSubscriptionExposedIdBodyBillingCycleAnchor $billing_cycle_anchor;

    public PostSubscriptionsSubscriptionExposedIdBodyBillingSchedules|string $billing_schedules;

    public string|PostSubscriptionsSubscriptionExposedIdBodyBillingThresholdsOption1 $billing_thresholds;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public PostSubscriptionsSubscriptionExposedIdBodyCancellationDetails $cancellation_details;

    public CollectionMethod $collection_method;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $default_source;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostSubscriptionsSubscriptionExposedIdBodyDiscounts|string $discounts;

    public StringMap $expand;

    public PostSubscriptionsSubscriptionExposedIdBodyInvoiceSettings $invoice_settings;

    public PostSubscriptionsSubscriptionExposedIdBodyItems $items;

    public string|stdClass $metadata;

    public bool $off_session;

    public string $on_behalf_of;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPauseCollectionOption1 $pause_collection;

    public PaymentBehavior2 $payment_behavior;

    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettings $payment_settings;

    public string|PostSubscriptionsSubscriptionExposedIdBodyPendingInvoiceItemIntervalOption1 $pending_invoice_item_interval;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;

    public string|PostSubscriptionsSubscriptionExposedIdBodyTransferDataOption1 $transfer_data;

    public string|int $trial_end;

    public bool $trial_from_plan;

    public PostSubscriptionsSubscriptionExposedIdBodyTrialSettings $trial_settings;
}
