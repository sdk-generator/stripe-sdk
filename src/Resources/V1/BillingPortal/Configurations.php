<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1\BillingPortal;

final class Configurations extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/billing_portal/configurations',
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
                'type' => '\\StripeSDK\\Responses\\V1\\BillingPortal\\Configurations\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * List portal configurations
     *
     * <p>Returns a list of configurations that describe the functionality of the customer portal.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\BillingPortal\Configurations\Get $query = null): \StripeSDK\Responses\V1\BillingPortal\Configurations\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\BillingPortal\Configurations\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/v1/billing_portal/configurations',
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
                'type' => '\\StripeSDK\\DTOs\\BillingPortal\\Configuration',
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
     * Create a portal configuration
     *
     * <p>Creates a configuration that describes the functionality and behavior of a PortalSession</p>
     */
    public function post(\StripeSDK\Bodies\Form\V1\BillingPortal\Configurations\Post $body): \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }

    private const array GET_BY_CONFIGURATION = [
        'method' => 'GET',
        'path' => '/v1/billing_portal/configurations/{configuration}',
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
                'type' => '\\StripeSDK\\DTOs\\BillingPortal\\Configuration',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'configuration' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    /**
     * Retrieve a portal configuration
     *
     * <p>Retrieves a configuration that describes the functionality of the customer portal.</p>
     */
    public function getByConfiguration(string $configuration, ?\StripeSDK\Params\Query\V1\BillingPortal\Configurations\ByConfiguration\Get $query = null): \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_CONFIGURATION), path: ['configuration' => $configuration], query: $query);
        return $result;
    }

    private const array POST_BY_CONFIGURATION = [
        'method' => 'POST',
        'path' => '/v1/billing_portal/configurations/{configuration}',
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
                'type' => '\\StripeSDK\\DTOs\\BillingPortal\\Configuration',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'configuration' => [
                'maxLength' => 5000,
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Update a portal configuration
     *
     * <p>Updates a configuration that describes the functionality of the customer portal.</p>
     */
    public function postByConfiguration(string $configuration, \StripeSDK\Bodies\Form\V1\BillingPortal\Configurations\ByConfiguration\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\BillingPortal\Configuration|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_CONFIGURATION), path: ['configuration' => $configuration], body: $body);
        return $result;
    }
}
