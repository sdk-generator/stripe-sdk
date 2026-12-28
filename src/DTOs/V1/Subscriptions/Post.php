<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Subscriptions\Post\{AddInvoiceItems, BillingSchedules, Discounts, Items};
use \StripeSDK\DTOs\V1\Subscriptions\Post\{
    AutomaticTax, BillingCycleAnchorConfig, BillingMode, InvoiceSettings, PaymentSettings, TransferData, TrialSettings
};
use \StripeSDK\DTOs\V1\Subscriptions\Post\BillingThresholds\Option1;
use \StripeSDK\DTOs\V1\Subscriptions\Post\PendingInvoiceItemInterval\Option1 as PendingInvoiceItemIntervalOption1;
use \StripeSDK\Enums\{InvoiceCollectionMethod, PortalSubscriptionCancelProrationBehavior};
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\PostPaymentBehavior;

final class Post extends DTO
{
    public AddInvoiceItems $add_invoice_items;

    public float|string $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public int $backdate_start_date;

    public int $billing_cycle_anchor;

    public BillingCycleAnchorConfig $billing_cycle_anchor_config;

    public BillingMode $billing_mode;

    public BillingSchedules $billing_schedules;

    public string|Option1 $billing_thresholds;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public InvoiceCollectionMethod $collection_method;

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

    public Discounts|string $discounts;

    public StringMap $expand;

    public InvoiceSettings $invoice_settings;

    public Items $items;

    public string|stdClass $metadata;

    public bool $off_session;

    public string $on_behalf_of;

    public PostPaymentBehavior $payment_behavior;

    public PaymentSettings $payment_settings;

    public string|PendingInvoiceItemIntervalOption1 $pending_invoice_item_interval;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    public TransferData $transfer_data;

    public string|int $trial_end;

    public bool $trial_from_plan;

    public int $trial_period_days;

    public TrialSettings $trial_settings;
}
