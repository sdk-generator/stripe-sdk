<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Radar\ValueLists\ByValueList;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    protected const array VALIDATION = [
        'alias' => [
            'maxLength' => 100,
        ],
        'name' => [
            'maxLength' => 100,
        ],
    ];

    /**
     * The name of the value list for use in rules.
     */
    public string $alias {
        set {
            $this->assigning('alias', $value);
            $this->alias = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Radar\ValueLists\ByValueList\Post\ByValueListMetadataMap $metadata;
    /**
     * The human-readable name of the value list.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
}
