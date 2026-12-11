<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Treasury\CreditReversals;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    public const array REQUIRED_FIELDS = [
        'received_credit',
    ];

    protected const array VALIDATION = [
        'received_credit' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Treasury\CreditReversals\Post\CreditReversalsMetadataMap $metadata;
    /**
     * The ReceivedCredit to reverse.
     */
    public string $received_credit {
        set {
            $this->assigning('received_credit', $value);
            $this->received_credit = $value;
        }
    }
}
