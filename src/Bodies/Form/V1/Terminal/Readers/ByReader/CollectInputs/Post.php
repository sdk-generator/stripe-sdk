<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\CollectInputs;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'inputs' => 'nested',
        'metadata' => 'deepObject',
    ];

    public const array REQUIRED_FIELDS = [
        'inputs',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * List of inputs to be collected from the customer using the Reader. Maximum 5 inputs.
     */
    public \StripeSDK\Collections\V1\Terminal\Readers\ByReader\CollectInputs\Post\CollectInputsInputsArray $inputs;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\CollectInputsMetadataMap $metadata;
}
