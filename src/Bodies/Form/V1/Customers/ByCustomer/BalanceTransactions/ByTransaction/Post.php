<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 350,
        ],
    ];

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
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction\Post\ByTransactionMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
