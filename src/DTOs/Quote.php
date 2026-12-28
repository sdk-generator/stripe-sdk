<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\Quote\{DefaultTaxRates, Discounts};
use \StripeSDK\DTOs\Quote\LineItems;
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\{InvoiceCollectionMethod, QuoteStatus};

final class Quote extends DTO
{
    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;

    #[Discriminator('deleted', ['true' => DeletedApplication::class], whenMissing: Application::class)]
    public string|Application|DeletedApplication|null $application;

    public ?int $application_fee_amount;

    public ?float $application_fee_percent;

    #[Required]
    public QuotesResourceAutomaticTax $automatic_tax;

    #[Required]
    public InvoiceCollectionMethod $collection_method;

    #[Required]
    public QuotesResourceComputed $computed;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public DefaultTaxRates $default_tax_rates;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public Discounts $discounts;

    #[Required]
    public int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    public ?QuotesResourceFromQuote $from_quote;

    #[Length(max: 5000), NullableField]
    public ?string $header;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Discriminator('deleted', ['true' => DeletedInvoice::class], whenMissing: Invoice::class)]
    public string|Invoice|DeletedInvoice|null $invoice;

    #[Required]
    public InvoiceSettingQuoteSetting $invoice_settings;

    public LineItems $line_items;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $number;

    #[Wire('object')]
    public const string OBJECT = 'quote';

    public string|Account|null $on_behalf_of;

    #[Required]
    public QuoteStatus $status;

    #[Required]
    public QuotesResourceStatusTransitions $status_transitions;

    public string|Subscription|null $subscription;

    #[Required]
    public QuotesResourceSubscriptionDataSubscriptionData $subscription_data;

    public string|SubscriptionSchedule|null $subscription_schedule;

    public string|TestClock|null $test_clock;

    #[Required]
    public QuotesResourceTotalDetails $total_details;

    public ?QuotesResourceTransferData $transfer_data;
}
