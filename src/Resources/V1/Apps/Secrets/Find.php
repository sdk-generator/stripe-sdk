<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\Apps\Secrets;

final class Find extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/apps/secrets/find',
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
                'type' => '\\StripeSDK\\DTOs\\Apps\\Secret',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Find a Secret
     *
     * <p>Finds a secret in the secret store by name and scope.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\Apps\Secrets\Find\Get $query = null): \StripeSDK\DTOs\Apps\Secret|\StripeSDK\DTOs\Error|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \StripeSDK\DTOs\Apps\Secret|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
