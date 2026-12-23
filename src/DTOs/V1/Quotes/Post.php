<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesBodyDiscounts, PostQuotesBodyLineItems, StringMap};
use \StripeSDK\DTOs\V1\Quotes\Post\{AutomaticTax, FromQuote, InvoiceSettings, SubscriptionData};
use \StripeSDK\DTOs\V1\Quotes\Post\TransferData\Option1;
use \StripeSDK\Enums\V1\Quotes\PostCollectionMethod;

final class Post extends DTO
{
    public int|string $application_fee_amount;

    public float|string $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public PostCollectionMethod $collection_method;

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

    public FromQuote $from_quote;

    public string $header;

    public InvoiceSettings $invoice_settings;

    public PostQuotesBodyLineItems $line_items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public SubscriptionData $subscription_data;

    #[Length(max: 5000)]
    public string $test_clock;

    public string|Option1 $transfer_data;
}
