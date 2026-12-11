<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\ApplePay;

final class Domains extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/apple_pay/domains',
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
                'type' => '\\StripeSDK\\Responses\\V1\\ApplePay\\Domains\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * <p>List apple pay domains.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\ApplePay\Domains\Get $query = null): \StripeSDK\Responses\V1\ApplePay\Domains\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\ApplePay\Domains\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v1/apple_pay/domains',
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
                'type' => '\\StripeSDK\\DTOs\\ApplePayDomain',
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
     * <p>Create an apple pay domain.</p>
     */
    public function post(\StripeSDK\Bodies\Form\V1\ApplePay\Domains\Post $body): \StripeSDK\DTOs\ApplePayDomain|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\ApplePayDomain|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array DELETE_BY_DOMAIN = [
        'method' => 'DELETE',
        'path' => '/v1/apple_pay/domains/{domain}',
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
                'type' => '\\StripeSDK\\DTOs\\Deleted\\ApplePayDomain',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'domain' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    /**
     * <p>Delete an apple pay domain.</p>
     */
    public function deleteByDomain(string $domain): \StripeSDK\DTOs\Deleted\ApplePayDomain|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Deleted\ApplePayDomain|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_DOMAIN), path: ['domain' => $domain]);
        return $result;
    }

    private const array GET_BY_DOMAIN = [
        'method' => 'GET',
        'path' => '/v1/apple_pay/domains/{domain}',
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
                'type' => '\\StripeSDK\\DTOs\\ApplePayDomain',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'domain' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    /**
     * <p>Retrieve an apple pay domain.</p>
     */
    public function getByDomain(string $domain, ?\StripeSDK\Params\Query\V1\ApplePay\Domains\ByDomain\Get $query = null): \StripeSDK\DTOs\ApplePayDomain|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\ApplePayDomain|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_DOMAIN), path: ['domain' => $domain], query: $query);
        return $result;
    }
}
