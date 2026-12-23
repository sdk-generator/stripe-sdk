<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems,
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyDiscounts,
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItems, StringMap
};
use \StripeSDK\Enums\{BillingCycleAnchor, CollectionMethod, PaymentBehavior2, ProrationBehavior};

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBody extends DTO
{
    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems $add_invoice_items;

    public float|string $application_fee_percent;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAutomaticTax $automatic_tax;

    #[Length(max: 5000)]
    public BillingCycleAnchor $billing_cycle_anchor;

    public string|PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyBillingThresholdsOption1 $billing_thresholds;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyCancellationDetails $cancellation_details;

    public CollectionMethod $collection_method;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $default_source;

    public StringMap|string $default_tax_rates;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyDiscounts|string $discounts;

    public StringMap $expand;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettings $invoice_settings;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItems $items;

    public string|stdClass $metadata;

    public bool $off_session;

    public string|PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPauseCollectionOption1 $pause_collection;

    public PaymentBehavior2 $payment_behavior;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettings $payment_settings;

    public string|PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPendingInvoiceItemIntervalOption1 $pending_invoice_item_interval;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;

    public string|PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyTransferDataOption1 $transfer_data;

    public string|int $trial_end;

    public bool $trial_from_plan;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyTrialSettings $trial_settings;
}
