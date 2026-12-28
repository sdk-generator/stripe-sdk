<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Location;
use \StripeSDK\DTOs\V1\Tax\Locations\Post;
use \StripeSDK\DTOs\V1\Tax\Locations\Get\Response200;
use \StripeSDK\Path\V1\Tax\Locations\ByLocation;
use \StripeSDK\Query\V1\Tax\Locations\Get;
use \StripeSDK\Query\V1\Tax\Locations\ByLocation\Get as ByLocationGet;

final class LocationsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Location|Error|null {
        /** @var Location|Error|null $result */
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
            responses: [200 => Location::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByLocation(
        ByLocation $path,
        ?ByLocationGet $query = null,
        ?Connector $connector = null,
    ): Location|Error|null {
        /** @var Location|Error|null $result */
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
            responses: [200 => Location::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
