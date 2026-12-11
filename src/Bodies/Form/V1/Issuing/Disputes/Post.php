<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\Disputes;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'evidence' => 'nested',
        'expand' => 'nested',
        'metadata' => 'deepObject',
        'treasury' => 'nested',
    ];

    protected const array VALIDATION = [
        'transaction' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The dispute amount in the card's currency and in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal). If not set, defaults to the full transaction amount.
     */
    public int $amount;
    /**
     * Evidence provided for the dispute.
     */
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\DisputesEvidenceDTO $evidence;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\DisputesMetadataMap $metadata;
    /**
     * The ID of the issuing transaction to create a dispute for. For transaction on Treasury FinancialAccounts, use `treasury.received_debit`.
     */
    public string $transaction {
        set {
            $this->assigning('transaction', $value);
            $this->transaction = $value;
        }
    }
    /**
     * Params for disputes related to Treasury FinancialAccounts
     */
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\DisputesTreasuryDTO $treasury;
}
