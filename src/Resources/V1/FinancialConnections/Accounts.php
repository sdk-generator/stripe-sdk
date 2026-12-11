<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\FinancialConnections;

final class Accounts extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/financial_connections/accounts',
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
                'type' => '\\StripeSDK\\Responses\\V1\\FinancialConnections\\Accounts\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * List Accounts
     *
     * <p>Returns a list of Financial Connections <code>Account</code> objects.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\FinancialConnections\Accounts\Get $query = null): \StripeSDK\Responses\V1\FinancialConnections\Accounts\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\FinancialConnections\Accounts\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_ACCOUNT = [
        'method' => 'GET',
        'path' => '/v1/financial_connections/accounts/{account}',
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
                'type' => '\\StripeSDK\\DTOs\\FinancialConnections\\Account',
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
    ];

    /**
     * Retrieve an Account
     *
     * <p>Retrieves the details of a Financial Connections <code>Account</code>.</p>
     */
    public function getByAccount(string $account, ?\StripeSDK\Params\Query\V1\FinancialConnections\Accounts\ByAccount\Get $query = null): \StripeSDK\DTOs\FinancialConnections\Account|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\FinancialConnections\Account|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ACCOUNT), path: ['account' => $account], query: $query);
        return $result;
    }
}
