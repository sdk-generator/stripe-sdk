<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Location as Location2;
use \StripeSDK\DTOs\Terminal\Location;
use \StripeSDK\DTOs\V1\Terminal\Locations\Post;
use \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post as Post2;
use \StripeSDK\DTOs\V1\Terminal\Locations\Get\Response200;
use \StripeSDK\Path\LocationPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1TerminalLocationsApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/terminal/locations',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): Location|Error|null {
        /** @var Location|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/locations',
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

    public static function deleteByLocation(
        LocationPath $path,
        ?Connector $connector = null,
    ): Location2|Error|null {
        /** @var Location2|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/terminal/locations/{location}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Location2::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByLocation(
        LocationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Location|Location2|Error|null {
        /** @var Location|Location2|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/terminal/locations/{location}',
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
            responses: [200 => new Discriminator('deleted', ['true' => Location2::class], whenMissing: Location::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByLocation(
        LocationPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Location|Location2|Error|null {
        /** @var Location|Location2|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/locations/{location}',
            path: $path,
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
            responses: [200 => new Discriminator('deleted', ['true' => Location2::class], whenMissing: Location::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
