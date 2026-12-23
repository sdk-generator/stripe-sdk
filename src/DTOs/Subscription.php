<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    StringMap, SubscriptionBillingSchedules, SubscriptionDefaultTaxRates, SubscriptionDiscounts
};
use \StripeSDK\DTOs\Subscription\Items;
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\{SubscriptionCollectionMethod, SubscriptionStatus};

final class Subscription extends DTO
{
    #[Discriminator('deleted', ['true' => DeletedApplication::class], whenMissing: Application::class)]
    public string|Application|DeletedApplication|null $application;

    public ?float $application_fee_percent;

    #[Required]
    public SubscriptionAutomaticTax $automatic_tax;

    #[Required]
    public int $billing_cycle_anchor;

    public ?SubscriptionsResourceBillingCycleAnchorConfig $billing_cycle_anchor_config;

    #[Required]
    public SubscriptionsResourceBillingMode $billing_mode;

    #[Required]
    public SubscriptionBillingSchedules $billing_schedules;

    public ?SubscriptionBillingThresholds $billing_thresholds;

    public ?int $cancel_at;

    #[Required]
    public bool $cancel_at_period_end;

    public ?int $canceled_at;

    public ?CancellationDetails $cancellation_details;

    #[Required]
    public SubscriptionCollectionMethod $collection_method;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?int $days_until_due;

    public string|PaymentMethod|null $default_payment_method;

    #[Discriminator('object')]
    public string|BankAccount|Card|Source|null $default_source;

    public ?SubscriptionDefaultTaxRates $default_tax_rates;

    #[Length(max: 500), NullableField]
    public ?string $description;

    #[Required]
    public SubscriptionDiscounts $discounts;

    public ?int $ended_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public SubscriptionsResourceSubscriptionInvoiceSettings $invoice_settings;

    #[Required]
    public Items $items;

    public string|Invoice|null $latest_invoice;

    #[Required]
    public bool $livemode;

    public ?SmorResourceManagedPayments $managed_payments;

    #[Required]
    public StringMap $metadata;

    public ?int $next_pending_invoice_item_invoice;

    #[Wire('object')]
    public const string OBJECT = 'subscription';

    public string|Account|null $on_behalf_of;

    public ?SubscriptionsResourcePauseCollection $pause_collection;

    public ?SubscriptionsResourcePaymentSettings $payment_settings;

    public ?SubscriptionPendingInvoiceItemInterval $pending_invoice_item_interval;

    public string|SetupIntent|null $pending_setup_intent;

    public ?SubscriptionsResourcePendingUpdate $pending_update;

    public SubscriptionsResourceSubscriptionPresentmentDetails $presentment_details;

    public string|SubscriptionSchedule|null $schedule;

    #[Required]
    public int $start_date;

    #[Required]
    public SubscriptionStatus $status;

    public SubscriptionsResourceStatusDetailsPublic $status_details;

    public string|TestClock|null $test_clock;

    public ?SubscriptionTransferData $transfer_data;

    public ?int $trial_end;

    public ?SubscriptionsResourceTrialSettingsTrialSettings $trial_settings;

    public ?int $trial_start;
}
