<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems,
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyDiscounts,
    PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItems, StringMap
};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\{
    AutomaticTax, CancellationDetails, InvoiceSettings, PaymentSettings, TrialSettings
};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\BillingThresholds\Option1;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PauseCollection\Option1 as Option12;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PendingInvoiceItemInterval\Option1 as Option13;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\TransferData\Option1 as Option14;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\{
    PostBillingCycleAnchor, PostCollectionMethod, PostPaymentBehavior, PostProrationBehavior
};

final class Post extends DTO
{
    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems $add_invoice_items;

    public float|string $application_fee_percent;

    public AutomaticTax $automatic_tax;

    #[Length(max: 5000)]
    public PostBillingCycleAnchor $billing_cycle_anchor;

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

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyDiscounts|string $discounts;

    public StringMap $expand;

    public InvoiceSettings $invoice_settings;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyItems $items;

    public string|stdClass $metadata;

    public bool $off_session;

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
