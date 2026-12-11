<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Payouts;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    public const array REQUIRED_FIELDS = [
        'amount',
        'currency',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
        'method' => [
            'maxLength' => 5000,
        ],
        'source_type' => [
            'maxLength' => 5000,
        ],
        'statement_descriptor' => [
            'maxLength' => 22,
        ],
    ];

    /**
     * A positive integer in cents representing how much to pay out.
     */
    public int $amount;
    /**
     * Three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html), in lowercase. Must be a [supported currency](https://stripe.com/docs/currencies).
     * Format: currency
     */
    public string $currency;
    /**
     * An arbitrary string attached to the object. Often useful for displaying to users.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * The ID of a bank account or a card to send the payout to. If you don't provide a destination, we use the default external account for the specified currency.
     */
    public string $destination;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Payouts\Post\PayoutsMetadataMap $metadata;
    /**
     * The method used to send this payout, which is `standard` or `instant`. We support `instant` for payouts to debit cards and bank accounts in certain countries. Learn more about [bank support for Instant Payouts](https://stripe.com/docs/payouts/instant-payouts-banks).
     */
    public \StripeSDK\Enums\MethodEnum $method {
        set {
            $this->assigning('method', $value);
            $this->method = $value;
        }
    }
    /**
     * The ID of a v2 FinancialAccount to send funds to.
     */
    public string $payout_method;
    /**
     * The balance type of your Stripe balance to draw this payout from. Balances for different payment sources are kept separately. You can find the amounts with the Balances API. One of `bank_account`, `card`, or `fpx`.
     */
    public \StripeSDK\Enums\SourceTypeEnum $source_type {
        set {
            $this->assigning('source_type', $value);
            $this->source_type = $value;
        }
    }
    /**
     * A string that displays on the recipient's bank or card statement (up to 22 characters). A `statement_descriptor` that's longer than 22 characters return an error. Most banks truncate this information and display it inconsistently. Some banks might not display it at all. For US ACH payouts, this maps to the ACH Company Entry Description field, which the NACHA standard limits to 10 characters. Stripe truncates descriptors longer than 10 characters for US ACH payouts.
     */
    public string $statement_descriptor {
        set {
            $this->assigning('statement_descriptor', $value);
            $this->statement_descriptor = $value;
        }
    }
}
