<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId;

final class Discount extends \StripeSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}/discount',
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
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\Deleted\\Discount',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'customer' => [
                'maxLength' => 5000,
            ],
            'subscription_exposed_id' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    /**
     * Delete a customer discount
     *
     * <p>Removes the currently applied discount on a customer.</p>
     */
    public function delete(\StripeSDK\PathParams\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount $identifier): \StripeSDK\DTOs\Deleted\Discount|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Deleted\Discount|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}/discount',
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
        'errorResponses' => [
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\StripeSDK\\DTOs\\Discount',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'customer' => [
                'maxLength' => 5000,
            ],
            'subscription_exposed_id' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    public function get(\StripeSDK\PathParams\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount $identifier, ?\StripeSDK\Params\Query\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount\Get $query = null): \StripeSDK\DTOs\Discount|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Discount|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }
}
