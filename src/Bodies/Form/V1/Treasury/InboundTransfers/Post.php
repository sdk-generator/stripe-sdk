<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Treasury\InboundTransfers;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    public const array REQUIRED_FIELDS = [
        'amount',
        'currency',
        'financial_account',
        'origin_payment_method',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
        'origin_payment_method' => [
            'maxLength' => 5000,
        ],
        'statement_descriptor' => [
            'maxLength' => 10,
        ],
    ];

    /**
     * Amount (in cents) to be transferred.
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
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The FinancialAccount to send funds to.
     */
    public string $financial_account;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Treasury\InboundTransfers\Post\InboundTransfersMetadataMap $metadata;
    /**
     * The origin payment method to be debited for the InboundTransfer.
     */
    public string $origin_payment_method {
        set {
            $this->assigning('origin_payment_method', $value);
            $this->origin_payment_method = $value;
        }
    }
    /**
     * The complete description that appears on your customers' statements. Maximum 10 characters. Can only include -#.$&*, spaces, and alphanumeric characters.
     */
    public string $statement_descriptor {
        set {
            $this->assigning('statement_descriptor', $value);
            $this->statement_descriptor = $value;
        }
    }
}
