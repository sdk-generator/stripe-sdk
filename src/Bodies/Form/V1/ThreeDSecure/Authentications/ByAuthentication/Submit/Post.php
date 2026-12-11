<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\ThreeDSecure\Authentications\ByAuthentication\Submit;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'fingerprinting_result' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The fingerprinting result of the issuer fingerprinting step.
     *
     * Refer to the [Issuer fingerprinting section of the Standalone 3DS guide](/payments/3d-secure/standalone-3d-secure#issuer-fingerprinting) for more information.
     */
    public string $fingerprinting_result {
        set {
            $this->assigning('fingerprinting_result', $value);
            $this->fingerprinting_result = $value;
        }
    }
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\ByAuthentication\Submit\Post\SubmitMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
