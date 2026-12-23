<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedTerminalReader, Error, GetTerminalReadersResponse200, PostTerminalReadersBody, PostTerminalReadersReaderBody,
    TerminalReader
};
use \StripeSDK\Path\ReaderPath;
use \StripeSDK\Query\{ExpandQuery, GetTerminalReadersQuery};

final class V1TerminalReadersApi extends StripeSDK
{
    public static function get(
        ?GetTerminalReadersQuery $query = null,
        ?Connector $connector = null,
    ): GetTerminalReadersResponse200|Error|null {
        /** @var GetTerminalReadersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/terminal/readers',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTerminalReadersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTerminalReadersBody $body,
        ?Connector $connector = null,
    ): TerminalReader|Error|null {
        /** @var TerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/readers',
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
            responses: [200 => TerminalReader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByReader(
        ReaderPath $path,
        ?Connector $connector = null,
    ): DeletedTerminalReader|Error|null {
        /** @var DeletedTerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/terminal/readers/{reader}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedTerminalReader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReader(
        ReaderPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TerminalReader|DeletedTerminalReader|Error|null {
        /** @var TerminalReader|DeletedTerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/terminal/readers/{reader}',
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalReader::class], whenMissing: TerminalReader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByReader(
        ReaderPath $path,
        PostTerminalReadersReaderBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalReader|DeletedTerminalReader|Error|null {
        /** @var TerminalReader|DeletedTerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/readers/{reader}',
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalReader::class], whenMissing: TerminalReader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
