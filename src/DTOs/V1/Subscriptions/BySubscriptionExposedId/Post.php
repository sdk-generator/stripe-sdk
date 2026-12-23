<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems,
    PostSubscriptionsSubscriptionExposedIdBodyBillingSchedules, PostSubscriptionsSubscriptionExposedIdBodyDiscounts,
    PostSubscriptionsSubscriptionExposedIdBodyItems, StringMap
};
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\{
    AutomaticTax, BillingCycleAnchor, CancellationDetails, InvoiceSettings, PaymentSettings, TrialSettings
};
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\BillingThresholds\Option1;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PauseCollection\Option1 as Option12;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PendingInvoiceItemInterval\Option1 as Option13;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\TransferData\Option1 as Option14;
use \StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\{
    PostCollectionMethod, PostPaymentBehavior, PostProrationBehavior
};

final class Post extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems $add_invoice_items;

    public float|string $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public BillingCycleAnchor $billing_cycle_anchor;

    public PostSubscriptionsSubscriptionExposedIdBodyBillingSchedules|string $billing_schedules;

    public string|Option1 $billing_thresholds;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public CancellationDetails $cancellation_details;

    public PostCollectionMethod $collection_method;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $default_source;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostSubscriptionsSubscriptionExposedIdBodyDiscounts|string $discounts;

    public StringMap $expand;

    public InvoiceSettings $invoice_settings;

    public PostSubscriptionsSubscriptionExposedIdBodyItems $items;

    public string|stdClass $metadata;

    public bool $off_session;

    public string $on_behalf_of;

    public string|Option12 $pause_collection;

    public PostPaymentBehavior $payment_behavior;

    public PaymentSettings $payment_settings;

    public string|Option13 $pending_invoice_item_interval;

    public PostProrationBehavior $proration_behavior;

    public int $proration_date;

    public string|Option14 $transfer_data;

    public string|int $trial_end;

    public bool $trial_from_plan;

    public TrialSettings $trial_settings;
}
