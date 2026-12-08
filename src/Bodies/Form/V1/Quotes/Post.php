<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Quotes;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'application_fee_amount' => 'nested',
        'application_fee_percent' => 'nested',
        'automatic_tax' => 'nested',
        'default_tax_rates' => 'nested',
        'description' => 'nested',
        'discounts' => 'nested',
        'expand' => 'nested',
        'footer' => 'nested',
        'from_quote' => 'nested',
        'header' => 'nested',
        'invoice_settings' => 'nested',
        'line_items' => 'nested',
        'metadata' => 'deepObject',
        'on_behalf_of' => 'nested',
        'subscription_data' => 'nested',
        'transfer_data' => 'nested',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'customer_account' => [
            'maxLength' => 5000,
        ],
        'test_clock' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The amount of the application fee (if any) that will be requested to be applied to the payment and transferred to the application owner's Stripe account. There cannot be any line items with recurring prices when using this field.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\FeeAmountDTO $application_fee_amount;
    /**
     * A non-negative decimal between 0 and 100, with at most two decimal places. This represents the percentage of the subscription invoice total that will be transferred to the application owner's Stripe account. There must be at least 1 line item with a recurring price to use this field.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\FeePercentDTO $application_fee_percent;
    /**
     * Settings for automatic tax lookup for this quote and resulting invoices and subscriptions.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\AutomaticTaxDTO $automatic_tax;
    /**
     * Either `charge_automatically`, or `send_invoice`. When charging automatically, Stripe will attempt to pay invoices at the end of the subscription cycle or at invoice finalization using the default payment method attached to the subscription or customer. When sending an invoice, Stripe will email your customer an invoice with payment instructions and mark the subscription as `active`. Defaults to `charge_automatically`.
     */
    public \StripeSDK\Enums\V1\Quotes\Post\CollectionMethodEnum $collection_method;
    /**
     * The customer for which this quote belongs to. A customer is required before finalizing the quote. Once specified, it cannot be changed.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * The account for which this quote belongs to. A customer or account is required before finalizing the quote. Once specified, it cannot be changed.
     */
    public string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    /**
     * The tax rates that will apply to any line item that does not have `tax_rates` set.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\TaxRatesDTO $default_tax_rates;
    /**
     * A description that will be displayed on the quote PDF. If no value is passed, the default description configured in your [quote template settings](https://dashboard.stripe.com/settings/billing/quote) will be used.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\QuotesDescriptionDTO $description;
    /**
     * The discounts applied to the quote.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\QuotesDiscountsDTO $discounts;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * A future timestamp on which the quote will be canceled if in `open` or `draft` status. Measured in seconds since the Unix epoch. If no value is passed, the default expiration date configured in your [quote template settings](https://dashboard.stripe.com/settings/billing/quote) will be used.
     * Format: unix-time
     */
    public int $expires_at;
    /**
     * A footer that will be displayed on the quote PDF. If no value is passed, the default footer configured in your [quote template settings](https://dashboard.stripe.com/settings/billing/quote) will be used.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\QuotesFooterDTO $footer;
    /**
     * Clone an existing quote. The new quote will be created in `status=draft`. When using this parameter, you cannot specify any other parameters except for `expires_at`.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\FromQuoteDTO $from_quote;
    /**
     * A header that will be displayed on the quote PDF. If no value is passed, the default header configured in your [quote template settings](https://dashboard.stripe.com/settings/billing/quote) will be used.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\QuotesHeaderDTO $header;
    /**
     * All invoices will be billed using the specified settings.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\InvoiceSettingsDTO $invoice_settings;
    /**
     * A list of line items the customer is being quoted for. Each line item includes information about the product, the quantity, and the resulting cost.
     */
    public \StripeSDK\Collections\V1\Quotes\Post\LineItemsCollection $line_items;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\QuotesMetadataMap $metadata;
    /**
     * The account on behalf of which to charge.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\OnBehalfDTO $on_behalf_of;
    /**
     * When creating a subscription or subscription schedule, the specified configuration data will be used. There must be at least one line item with a recurring price for a subscription or subscription schedule to be created. A subscription schedule is created if `subscription_data[effective_date]` is present and in the future, otherwise a subscription is created.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\SubscriptionDataDTO $subscription_data;
    /**
     * ID of the test clock to attach to the quote.
     */
    public string $test_clock {
        set {
            $this->assigning('test_clock', $value);
            $this->test_clock = $value;
        }
    }
    /**
     * The data with which to automatically create a Transfer for each of the invoices.
     */
    public \StripeSDK\DTOs\V1\Quotes\Post\TransferDataDTO $transfer_data;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'collection_method' => is_string($value) ? $this->collection_method = \StripeSDK\Enums\V1\Quotes\Post\CollectionMethodEnum::from($value) : parent::assignMember($name, $value),
            'customer' => is_string($value) ? $this->customer = $value : parent::assignMember($name, $value),
            'customer_account' => is_string($value) ? $this->customer_account = $value : parent::assignMember($name, $value),
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'expires_at' => is_int($value) ? $this->expires_at = $value : parent::assignMember($name, $value),
            'test_clock' => is_string($value) ? $this->test_clock = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
