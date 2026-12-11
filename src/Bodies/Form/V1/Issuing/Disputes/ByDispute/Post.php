<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\Disputes\ByDispute;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'evidence' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    /**
     * The dispute amount in the card's currency and in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal).
     */
    public int $amount;
    /**
     * Evidence provided for the dispute.
     */
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\ByDisputeEvidenceDTO $evidence;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\ByDisputeMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
