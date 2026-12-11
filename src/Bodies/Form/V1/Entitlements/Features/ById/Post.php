<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Entitlements\Features\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 80,
        ],
    ];

    /**
     * Inactive features cannot be attached to new products and will not be returned from the features list endpoint.
     */
    public bool $active;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of key-value pairs that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
     */
    public \StripeSDK\DTOs\V1\Entitlements\Features\ById\Post\ByIdMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The feature's name, for your own purpose, not meant to be displayable to the customer.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
}
