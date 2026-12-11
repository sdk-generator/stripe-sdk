<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\WebhookEndpoints;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'description' => 'nested',
        'enabled_events' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'enabled_events',
        'url',
    ];

    protected const array VALIDATION = [
        'api_version' => [
            'maxLength' => 5000,
        ],
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Events sent to this endpoint will be generated with this Stripe Version instead of your account's default Stripe Version.
     */
    public \StripeSDK\Enums\ApiVersionEnum $api_version {
        set {
            $this->assigning('api_version', $value);
            $this->api_version = $value;
        }
    }
    /**
     * Whether this endpoint should receive events from connected accounts (`true`), or from your account (`false`). Defaults to `false`.
     */
    public bool $connect;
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
    public \StripeSDK\DTOs\V1\WebhookEndpoints\Post\WebhookEndpointsMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The URL of the webhook endpoint.
     */
    public string $url;
}
