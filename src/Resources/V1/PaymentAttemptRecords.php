<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1;

final class PaymentAttemptRecords extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/payment_attempt_records',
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
                'type' => '\\StripeSDK\\Responses\\V1\\PaymentAttemptRecords\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * List Payment Attempt Records
     *
     * <p>List all the Payment Attempt Records attached to the specified Payment Record.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\PaymentAttemptRecords\Get $query = null): \StripeSDK\Responses\V1\PaymentAttemptRecords\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \StripeSDK\Responses\V1\PaymentAttemptRecords\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/v1/payment_attempt_records/{id}',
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
                'type' => '\\StripeSDK\\DTOs\\Payment\\AttemptRecord',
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
    ];

    /**
     * Retrieve a Payment Attempt Record
     *
     * <p>Retrieves a Payment Attempt Record with the given ID</p>
     */
    public function getById(string $id, ?\StripeSDK\Params\Query\V1\PaymentAttemptRecords\ById\Get $query = null): \StripeSDK\DTOs\Payment\AttemptRecord|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Payment\AttemptRecord|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id], query: $query);
        return $result;
    }
}
