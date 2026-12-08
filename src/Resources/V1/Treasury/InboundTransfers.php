<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\Treasury;

final class InboundTransfers extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/treasury/inbound_transfers',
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
                'type' => '\\StripeSDK\\Responses\\V1\\Treasury\\InboundTransfers\\GetStatus200',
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
     * List all InboundTransfers
     *
     * <p>Returns a list of InboundTransfers sent from the specified FinancialAccount.</p>
     */
    public function get(\StripeSDK\Bodies\Form\V1\Treasury\InboundTransfers\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Treasury\InboundTransfers\Get $query = null): \StripeSDK\Responses\V1\Treasury\InboundTransfers\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \StripeSDK\Responses\V1\Treasury\InboundTransfers\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), body: $body, query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v1/treasury/inbound_transfers',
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
                'type' => '\\StripeSDK\\DTOs\\Treasury\\InboundTransfer',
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
     * Create an InboundTransfer
     *
     * <p>Creates an InboundTransfer.</p>
     */
    public function post(\StripeSDK\Bodies\Form\V1\Treasury\InboundTransfers\Post $body): \StripeSDK\DTOs\Treasury\InboundTransfer|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Treasury\InboundTransfer|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/v1/treasury/inbound_transfers/{id}',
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
                'type' => '\\StripeSDK\\DTOs\\Treasury\\InboundTransfer',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'id' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Retrieve an InboundTransfer
     *
     * <p>Retrieves the details of an existing InboundTransfer.</p>
     */
    public function getById(string $id, \StripeSDK\Bodies\Form\V1\Treasury\InboundTransfers\ById\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Treasury\InboundTransfers\ById\Get $query = null): \StripeSDK\DTOs\Treasury\InboundTransfer|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Treasury\InboundTransfer|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id], body: $body, query: $query);
        return $result;
    }
}
