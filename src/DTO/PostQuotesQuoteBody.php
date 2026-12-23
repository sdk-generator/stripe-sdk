<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesQuoteBodyDiscounts, PostQuotesQuoteBodyLineItems, StringMap};
use \StripeSDK\Enums\CollectionMethod;

final class PostQuotesQuoteBody extends DTO
{
    public int|string $application_fee_amount;

    public float|string $application_fee_percent;

    public PostQuotesQuoteBodyAutomaticTax $automatic_tax;

    public CollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap|string $default_tax_rates;

    public string $description;

    public PostQuotesQuoteBodyDiscounts|string $discounts;

    public StringMap $expand;

    public int $expires_at;

    public string $footer;

    public string $header;

    public PostQuotesQuoteBodyInvoiceSettings $invoice_settings;

    public PostQuotesQuoteBodyLineItems $line_items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public PostQuotesQuoteBodySubscriptionData $subscription_data;

    public string|PostQuotesQuoteBodyTransferDataOption1 $transfer_data;
}
