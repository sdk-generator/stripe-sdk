<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\CreditNotes\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    protected const array VALIDATION = [
        'memo' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Credit note memo.
     */
    public string $memo {
        set {
            $this->assigning('memo', $value);
            $this->memo = $value;
        }
    }
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\CreditNotes\ById\Post\ByIdMetadataMap $metadata;
}
