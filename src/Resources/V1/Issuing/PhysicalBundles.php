<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\Issuing;

final class PhysicalBundles extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/issuing/physical_bundles',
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
                'type' => '\\StripeSDK\\Responses\\V1\\Issuing\\PhysicalBundles\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * List all physical bundles
     *
     * <p>Returns a list of physical bundle objects. The objects are sorted in descending order by creation date, with the most recently created object appearing first.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\Issuing\PhysicalBundles\Get $query = null): \StripeSDK\Responses\V1\Issuing\PhysicalBundles\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\Issuing\PhysicalBundles\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_PHYSICAL_BUNDLE = [
        'method' => 'GET',
        'path' => '/v1/issuing/physical_bundles/{physical_bundle}',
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
                'type' => '\\StripeSDK\\DTOs\\Issuing\\PhysicalBundle',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'physical_bundle' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    /**
     * Retrieve a physical bundle
     *
     * <p>Retrieves a physical bundle object.</p>
     */
    public function getByPhysicalBundle(string $physical_bundle, ?\StripeSDK\Params\Query\V1\Issuing\PhysicalBundles\ByPhysicalBundle\Get $query = null): \StripeSDK\DTOs\Issuing\PhysicalBundle|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\Issuing\PhysicalBundle|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_PHYSICAL_BUNDLE), path: ['physical_bundle' => $physical_bundle], query: $query);
        return $result;
    }
}
