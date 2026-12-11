<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Billing\CreditGrants\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'expires_at' => 'nested',
        'metadata' => 'deepObject',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The time when the billing credits created by this credit grant expire. If set to empty, the billing credits never expire.
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $expires_at;
    /**
     * Set of key-value pairs you can attach to an object. You can use this to store additional information about the object (for example, cost basis) in a structured format.
     */
    public \StripeSDK\DTOs\V1\Billing\CreditGrants\ById\Post\ByIdMetadataMap $metadata;
}
