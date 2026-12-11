<?php

declare(strict_types=1);

namespace StripeSDK\Resources\V1;

final class CountrySpecs extends \StripeSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v1/country_specs',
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
                'type' => '\\StripeSDK\\Responses\\V1\\CountrySpecs\\GetStatus200',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * List Country Specs
     *
     * <p>Lists all Country Spec objects available in the API.</p>
     */
    public function get(?\StripeSDK\Params\Query\V1\CountrySpecs\Get $query = null): \StripeSDK\Responses\V1\CountrySpecs\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\Responses\V1\CountrySpecs\GetStatus200|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_COUNTRY = [
        'method' => 'GET',
        'path' => '/v1/country_specs/{country}',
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
                'type' => '\\StripeSDK\\DTOs\\CountrySpec',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\StripeSDK\\DTOs\\Error',
                'schemaNullable' => false,
            ],
        ],
        'validation' => [
            'country' => [
                'maxLength' => 5000,
            ],
        ],
    ];

    /**
     * Retrieve a Country Spec
     *
     * <p>Returns a Country Spec for a given Country code.</p>
     */
    public function getByCountry(string $country, ?\StripeSDK\Params\Query\V1\CountrySpecs\ByCountry\Get $query = null): \StripeSDK\DTOs\CountrySpec|\StripeSDK\DTOs\Error|null
    {
        /** @var \StripeSDK\DTOs\CountrySpec|\StripeSDK\DTOs\Error|null $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_COUNTRY), path: ['country' => $country], query: $query);
        return $result;
    }
}
