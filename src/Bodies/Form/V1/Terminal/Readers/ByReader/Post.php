<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'label' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'label' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The new label of the reader.
     */
    public string|\SDKGenerator\Runtime\Clear $label {
        set {
            $this->assigning('label', $value);
            $this->label = $value;
        }
    }
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\Post\ByReaderMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
