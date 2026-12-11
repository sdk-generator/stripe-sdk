<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\FileLinks\ByLink;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'expires_at' => 'nested',
        'metadata' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A future timestamp after which the link will no longer be usable, or `now` to expire the link immediately.
     */
    public \StripeSDK\DTOs\V1\FileLinks\ByLink\Post\ExpiresAtDTO|\SDKGenerator\Runtime\Clear $expires_at;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\FileLinks\ByLink\Post\ByLinkMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
