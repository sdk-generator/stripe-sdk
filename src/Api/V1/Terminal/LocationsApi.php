<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Location as DeletedTerminalLocation;
use \StripeSDK\DTOs\Terminal\Location;
use \StripeSDK\DTOs\V1\Terminal\Locations\Post;
use \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post as ByLocationPost;
use \StripeSDK\DTOs\V1\Terminal\Locations\Get\Response200;
use \StripeSDK\Path\V1\Terminal\Locations\ByLocation;
use \StripeSDK\Query\V1\Terminal\Locations\Get;
use \StripeSDK\Query\V1\Terminal\Locations\ByLocation\Get as ByLocationGet;

final class LocationsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ByLocation $path,
        ?Connector $connector = null,
    ): DeletedTerminalLocation|Error|null {
        /** @var DeletedTerminalLocation|Error|null $result */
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
            responses: [200 => DeletedTerminalLocation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByLocation(
        ByLocation $path,
        ?ByLocationGet $query = null,
        ?Connector $connector = null,
    ): Location|DeletedTerminalLocation|Error|null {
        /** @var Location|DeletedTerminalLocation|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalLocation::class], whenMissing: Location::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByLocation(
        ByLocation $path,
        ByLocationPost|null $body = null,
        ?Connector $connector = null,
    ): Location|DeletedTerminalLocation|Error|null {
        /** @var Location|DeletedTerminalLocation|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalLocation::class], whenMissing: Location::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
