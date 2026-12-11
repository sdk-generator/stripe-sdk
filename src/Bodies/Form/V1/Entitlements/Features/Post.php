<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Entitlements\Features;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    public const array REQUIRED_FIELDS = [
        'lookup_key',
        'name',
    ];

    protected const array VALIDATION = [
        'lookup_key' => [
            'maxLength' => 80,
        ],
        'name' => [
            'maxLength' => 80,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A unique key you provide as your own system identifier. This may be up to 80 characters.
     */
    public string $lookup_key {
        set {
            $this->assigning('lookup_key', $value);
            $this->lookup_key = $value;
        }
    }
    /**
     * Set of key-value pairs that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
     */
    public \StripeSDK\DTOs\V1\Entitlements\Features\Post\FeaturesMetadataMap $metadata;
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
