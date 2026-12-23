<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesBodyDiscounts, PostQuotesBodyLineItems, StringMap};
use \StripeSDK\Enums\CollectionMethod;

final class PostQuotesBody extends DTO
{
    public int|string $application_fee_amount;

    public float|string $application_fee_percent;

    public PostQuotesBodyAutomaticTax $automatic_tax;

    public CollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostQuotesBodyDiscounts|string $discounts;

    public StringMap $expand;

    public int $expires_at;

    public string $footer;

    public PostQuotesBodyFromQuote $from_quote;

    public string $header;

    public PostQuotesBodyInvoiceSettings $invoice_settings;

    public PostQuotesBodyLineItems $line_items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public PostQuotesBodySubscriptionData $subscription_data;

    #[Length(max: 5000)]
    public string $test_clock;

    public string|PostQuotesBodyTransferDataOption1 $transfer_data;
}
