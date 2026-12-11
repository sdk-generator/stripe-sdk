<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\WebhookEndpoints\ByWebhookEndpoint;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'description' => 'nested',
        'enabled_events' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * An optional description of what the webhook is used for.
     */
    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * Disable the webhook endpoint if set to true.
     */
    public bool $disabled;
    /**
     * The list of events to enable for this endpoint. You may specify `['*']` to enable all events, except those that require explicit selection.
     */
    public \StripeSDK\Collections\EnabledEventsEnumArray $enabled_events;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\WebhookEndpoints\ByWebhookEndpoint\Post\ByWebhookEndpointMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The URL of the webhook endpoint.
     */
    public string $url;
}
