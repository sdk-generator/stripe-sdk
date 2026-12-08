<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\Accounts\ByAccount;

final class Capabilities extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/accounts/{account}/capabilities',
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
                'type' => '\\StripeSDK\\Responses\\V1\\Accounts\\ByAccount\\Capabilities\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'account' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * List all account capabilities
     *
     * <p>Returns a list of capabilities associated with the account. The capabilities are returned sorted by creation date, with the most recent capability appearing first.</p>
     */
    public function get(string $account, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Capabilities\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Accounts\ByAccount\Capabilities\Get $query = null): \StripeSDK\Responses\V1\Accounts\ByAccount\Capabilities\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\Accounts\ByAccount\Capabilities\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['account' => $account], body: $body, query: $query);
        return $result;
    }

    private const array GET_BY_CAPABILITY = [
        'method' => 'GET',
        'path' => '/v1/accounts/{account}/capabilities/{capability}',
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
                'type' => '\\StripeSDK\\DTOs\\Capability',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'account' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Retrieve an Account Capability
     *
     * <p>Retrieves information about the specified Account Capability.</p>
     */
    public function getByCapability(\StripeSDK\PathParams\V1\Accounts\ByAccount\Capabilities\ByCapability $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Capabilities\ByCapability\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Accounts\ByAccount\Capabilities\ByCapability\Get $query = null): \StripeSDK\DTOs\Capability|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Capability|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_CAPABILITY), path: $identifier, body: $body, query: $query);
        return $result;
    }

    private const array POST_BY_CAPABILITY = [
        'method' => 'POST',
        'path' => '/v1/accounts/{account}/capabilities/{capability}',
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
                'type' => '\\StripeSDK\\DTOs\\Capability',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'account' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Update an Account Capability
     *
     * <p>Updates an existing Account Capability. Request or remove a capability by updating its <code>requested</code> parameter.</p>
     */
    public function postByCapability(\StripeSDK\PathParams\V1\Accounts\ByAccount\Capabilities\ByCapability $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Capabilities\ByCapability\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Capability|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Capability|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_CAPABILITY), path: $identifier, body: $body);
        return $result;
    }
}
