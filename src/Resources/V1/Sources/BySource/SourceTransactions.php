<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\Sources\BySource;

final class SourceTransactions extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/sources/{source}/source_transactions',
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
                'type' => '\\StripeSDK\\Responses\\V1\\Sources\\BySource\\SourceTransactions\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'source' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * <p>List source transactions for a given source.</p>
     */
    public function get(string $source, \StripeSDK\Bodies\Form\V1\Sources\BySource\SourceTransactions\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Sources\BySource\SourceTransactions\Get $query = null): \StripeSDK\Responses\V1\Sources\BySource\SourceTransactions\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\Sources\BySource\SourceTransactions\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['source' => $source], body: $body, query: $query);
        return $result;
    }

    private const array GET_BY_SOURCE_TRANSACTION = [
        'method' => 'GET',
        'path' => '/v1/sources/{source}/source_transactions/{source_transaction}',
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
                'type' => '\\StripeSDK\\DTOs\\Source\\Transaction',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'source' => [
                'maxLength' => 5000,
            ],
            'source_transaction' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Retrieve a source transaction
     *
     * <p>Retrieve an existing source transaction object. Supply the unique source ID from a source creation request and the source transaction ID and Stripe will return the corresponding up-to-date source object information.</p>
     */
    public function getBySourceTransaction(\StripeSDK\PathParams\V1\Sources\BySource\SourceTransactions\BySourceTransaction $identifier, \StripeSDK\Bodies\Form\V1\Sources\BySource\SourceTransactions\BySourceTransaction\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Sources\BySource\SourceTransactions\BySourceTransaction\Get $query = null): \StripeSDK\DTOs\Source\Transaction|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Source\Transaction|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_SOURCE_TRANSACTION), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
