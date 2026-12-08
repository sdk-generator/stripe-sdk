<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\FinancialConnections\Accounts\ByAccount;

final class Owners extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/financial_connections/accounts/{account}/owners',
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
                'type' => '\\StripeSDK\\Responses\\V1\\FinancialConnections\\Accounts\\ByAccount\\Owners\\GetStatus200',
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
     * List Account Owners
     *
     * <p>Lists all owners for a given <code>Account</code></p>
     */
    public function get(string $account, \StripeSDK\Bodies\Form\V1\FinancialConnections\Accounts\ByAccount\Owners\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\FinancialConnections\Accounts\ByAccount\Owners\Get $query = null): \StripeSDK\Responses\V1\FinancialConnections\Accounts\ByAccount\Owners\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \StripeSDK\Responses\V1\FinancialConnections\Accounts\ByAccount\Owners\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['account' => $account], body: $body, query: $query);
        return $result;
    }
}
