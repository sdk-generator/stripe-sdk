<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostQuotesQuoteBodyDiscounts, PostQuotesQuoteBodyLineItems, StringMap};
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\{AutomaticTax, InvoiceSettings, SubscriptionData};
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\TransferData\Option1;
use \StripeSDK\Enums\V1\Quotes\ByQuote\PostCollectionMethod;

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

    public PostQuotesQuoteBodyDiscounts|string $discounts;

    public StringMap $expand;

    public int $expires_at;

    public string $footer;

    public string $header;

    public InvoiceSettings $invoice_settings;

    public PostQuotesQuoteBodyLineItems $line_items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public SubscriptionData $subscription_data;

    public string|Option1 $transfer_data;
}
