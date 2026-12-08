<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1;

final class ShippingRates extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/shipping_rates',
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
                'type' => '\\StripeSDK\\Responses\\V1\\ShippingRates\\GetStatus200',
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
     * List all shipping rates
     *
     * <p>Returns a list of your shipping rates.</p>
     */
    public function get(\StripeSDK\Bodies\Form\V1\ShippingRates\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\ShippingRates\Get $query = null): \StripeSDK\Responses\V1\ShippingRates\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\ShippingRates\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), body: $body, query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v1/shipping_rates',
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
                'type' => '\\StripeSDK\\DTOs\\ShippingRate',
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
     * Create a shipping rate
     *
     * <p>Creates a new shipping rate object.</p>
     */
    public function post(\StripeSDK\Bodies\Form\V1\ShippingRates\Post $body): \StripeSDK\DTOs\ShippingRate|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\ShippingRate|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array GET_BY_SHIPPING_RATE_TOKEN = [
        'method' => 'GET',
        'path' => '/v1/shipping_rates/{shipping_rate_token}',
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
                'type' => '\\StripeSDK\\DTOs\\ShippingRate',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'shipping_rate_token' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Retrieve a shipping rate
     *
     * <p>Returns the shipping rate object with the given ID.</p>
     */
    public function getByShippingRateToken(string $shipping_rate_token, \StripeSDK\Bodies\Form\V1\ShippingRates\ByShippingRateToken\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\ShippingRates\ByShippingRateToken\Get $query = null): \StripeSDK\DTOs\ShippingRate|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\ShippingRate|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_SHIPPING_RATE_TOKEN), path: ['shipping_rate_token' => $shipping_rate_token], body: $body, query: $query);
        return $result;
    }

    private const array POST_BY_SHIPPING_RATE_TOKEN = [
        'method' => 'POST',
        'path' => '/v1/shipping_rates/{shipping_rate_token}',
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
                'type' => '\\StripeSDK\\DTOs\\ShippingRate',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'shipping_rate_token' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Update a shipping rate
     *
     * <p>Updates an existing shipping rate object.</p>
     */
    public function postByShippingRateToken(string $shipping_rate_token, \StripeSDK\Bodies\Form\V1\ShippingRates\ByShippingRateToken\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\ShippingRate|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\ShippingRate|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_SHIPPING_RATE_TOKEN), path: ['shipping_rate_token' => $shipping_rate_token], body: $body);
        return $result;
    }
}
