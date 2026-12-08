<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1;

final class EphemeralKeys extends \StripeSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/v1/ephemeral_keys',
        'security' => [
            [
                'basicAuth' => [],
            ],
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\StripeSDK\\DTOs\\Error',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\EphemeralKey',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Create an ephemeral key
     *
     * <p>Creates a short-lived API key for a given resource.</p>
     */
    public function post(\StripeSDK\Bodies\Form\V1\EphemeralKeys\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\EphemeralKey|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\EphemeralKey|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array DELETE_BY_KEY = [
        'method' => 'DELETE',
        'path' => '/v1/ephemeral_keys/{key}',
        'security' => [
            [
                'basicAuth' => [],
            ],
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\StripeSDK\\DTOs\\Error',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\EphemeralKey',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'key' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Immediately invalidate an ephemeral key
     *
     * <p>Invalidates a short-lived API key for a given resource.</p>
     */
    public function deleteByKey(string $key, \StripeSDK\Bodies\Form\V1\EphemeralKeys\ByKey\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\EphemeralKey|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\EphemeralKey|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_KEY), path: ['key' => $key], body: $body);
        return $result;
    }
}
