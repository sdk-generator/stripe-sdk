<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Climate\Orders\ByOrder;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'beneficiary' => 'nested',
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    /**
     * Publicly sharable reference for the end beneficiary of carbon removal. Assumed to be the Stripe account if not set.
     */
    public \StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post\ByOrderBeneficiaryDTO|\SDKGenerator\Runtime\Clear $beneficiary;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post\ByOrderMetadataMap $metadata;
}
