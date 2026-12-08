<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Forwarding\Requests;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'deepObject',
        'replacements' => 'nested',
        'request' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'payment_method',
        'replacements',
        'url',
    ];

    protected const array VALIDATION = [
        'payment_method' => [
            'maxLength' => 5000,
        ],
        'url' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Forwarding\Requests\Post\RequestsMetadataMap $metadata;
    /**
     * The PaymentMethod to insert into the forwarded request. Forwarding previously consumed PaymentMethods is allowed.
     */
    public string $payment_method {
        set {
            $this->assigning('payment_method', $value);
            $this->payment_method = $value;
        }
    }
    /**
     * The field kinds to be replaced in the forwarded request.
     */
    public \StripeSDK\Collections\V1\Forwarding\Requests\Post\RequestsReplacementsCollection $replacements;
    /**
     * The request body and headers to be sent to the destination endpoint.
     */
    public \StripeSDK\DTOs\V1\Forwarding\Requests\Post\ForwardingRequestsDTO $request;
    /**
     * The destination URL for the forwarded request. Must be supported by the config.
     */
    public string $url {
        set {
            $this->assigning('url', $value);
            $this->url = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'payment_method' => is_string($value) ? $this->payment_method = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
