<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedTerminalLocation, Error, GetTerminalLocationsResponse200, PostTerminalLocationsBody,
    PostTerminalLocationsLocationBody, TerminalLocation
};
use \StripeSDK\Path\LocationPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1TerminalLocationsApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetTerminalLocationsResponse200|Error|null {
        /** @var GetTerminalLocationsResponse200|Error|null $result */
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
            responses: [200 => GetTerminalLocationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTerminalLocationsBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalLocation|Error|null {
        /** @var TerminalLocation|Error|null $result */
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
            responses: [200 => TerminalLocation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByLocation(
        LocationPath $path,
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
        LocationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TerminalLocation|DeletedTerminalLocation|Error|null {
        /** @var TerminalLocation|DeletedTerminalLocation|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalLocation::class], whenMissing: TerminalLocation::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByLocation(
        LocationPath $path,
        PostTerminalLocationsLocationBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalLocation|DeletedTerminalLocation|Error|null {
        /** @var TerminalLocation|DeletedTerminalLocation|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalLocation::class], whenMissing: TerminalLocation::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
