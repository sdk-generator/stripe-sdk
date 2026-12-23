<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Reader as Reader2;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\Terminal\Readers\Post;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\Post as Post2;
use \StripeSDK\DTOs\V1\Terminal\Readers\Get\Response200;
use \StripeSDK\Path\ReaderPath;
use \StripeSDK\Query\{ExpandQuery, GetTerminalReadersQuery};

final class V1TerminalReadersApi extends StripeSDK
{
    public static function get(
        ?GetTerminalReadersQuery $query = null,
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
        ReaderPath $path,
        ?Connector $connector = null,
    ): Reader2|Error|null {
        /** @var Reader2|Error|null $result */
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
            responses: [200 => Reader2::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReader(
        ReaderPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Reader|Reader2|Error|null {
        /** @var Reader|Reader2|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => Reader2::class], whenMissing: Reader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByReader(
        ReaderPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Reader|Reader2|Error|null {
        /** @var Reader|Reader2|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => Reader2::class], whenMissing: Reader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
