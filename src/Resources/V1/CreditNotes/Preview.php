<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\CreditNotes;

final class Preview extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/credit_notes/preview',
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
                'type' => '\\StripeSDK\\DTOs\\Credit\\Note',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Preview a credit note
     *
     * <p>Get a preview of a credit note without creating it.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\CreditNotes\Preview\Get $query = null): \StripeSDK\DTOs\Credit\Note|\StripeSDK\DTOs\Error|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \StripeSDK\DTOs\Credit\Note|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
