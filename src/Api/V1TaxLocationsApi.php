<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTaxLocationsResponse200, PostTaxLocationsBody, TaxLocation};
use \StripeSDK\Path\LocationPath;
use \StripeSDK\Query\{ExpandQuery, GetTaxLocationsQuery};

final class V1TaxLocationsApi extends StripeSDK
{
    public static function get(
        GetTaxLocationsQuery $query,
        ?Connector $connector = null,
    ): GetTaxLocationsResponse200|Error|null {
        /** @var GetTaxLocationsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/locations',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTaxLocationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTaxLocationsBody $body,
        ?Connector $connector = null,
    ): TaxLocation|Error|null {
        /** @var TaxLocation|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/locations',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TaxLocation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByLocation(
        LocationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TaxLocation|Error|null {
        /** @var TaxLocation|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/locations/{location}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TaxLocation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
