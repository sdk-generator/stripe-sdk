<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Reader as DeletedTerminalReader;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\Terminal\Readers\Post;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\Post as ByReaderPost;
use \StripeSDK\DTOs\V1\Terminal\Readers\Get\Response200;
use \StripeSDK\Path\V1\Terminal\Readers\ByReader;
use \StripeSDK\Query\V1\Terminal\Readers\Get;
use \StripeSDK\Query\V1\Terminal\Readers\ByReader\Get as ByReaderGet;

final class ReadersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Reader|Error|null {
        /** @var Reader|Error|null $result */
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
            responses: [200 => Reader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByReader(
        ByReader $path,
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
        ByReader $path,
        ?ByReaderGet $query = null,
        ?Connector $connector = null,
    ): Reader|DeletedTerminalReader|Error|null {
        /** @var Reader|DeletedTerminalReader|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalReader::class], whenMissing: Reader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByReader(
        ByReader $path,
        ByReaderPost|null $body = null,
        ?Connector $connector = null,
    ): Reader|DeletedTerminalReader|Error|null {
        /** @var Reader|DeletedTerminalReader|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalReader::class], whenMissing: Reader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
