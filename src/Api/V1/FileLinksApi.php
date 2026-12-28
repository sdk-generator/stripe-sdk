<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, FileLink};
use \StripeSDK\DTOs\V1\FileLinks\Post;
use \StripeSDK\DTOs\V1\FileLinks\ByLink\Post as ByLinkPost;
use \StripeSDK\DTOs\V1\FileLinks\Get\Response200;
use \StripeSDK\Query\V1\FileLinks\Get;
use \StripeSDK\Query\V1\FileLinks\ByLink\Get as ByLinkGet;

final class FileLinksApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/file_links',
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
    ): FileLink|Error|null {
        /** @var FileLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/file_links',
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
            responses: [200 => FileLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByLink(
        string $link,
        ?ByLinkGet $query = null,
        ?Connector $connector = null,
    ): FileLink|Error|null {
        /** @var FileLink|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/file_links/{link}',
            path: new UriParams(['link' => $link]),
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => FileLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByLink(
        string $link,
        ByLinkPost|null $body = null,
        ?Connector $connector = null,
    ): FileLink|Error|null {
        /** @var FileLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/file_links/{link}',
            path: new UriParams(['link' => $link]),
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
            responses: [200 => FileLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
