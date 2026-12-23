<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FileLink, GetFileLinksResponse200, PostFileLinksBody, PostFileLinksLinkBody};
use \StripeSDK\Query\{ExpandQuery, GetFileLinksQuery};

final class V1FileLinksApi extends StripeSDK
{
    public static function get(
        ?GetFileLinksQuery $query = null,
        ?Connector $connector = null,
    ): GetFileLinksResponse200|Error|null {
        /** @var GetFileLinksResponse200|Error|null $result */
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
            responses: [200 => GetFileLinksResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostFileLinksBody $body,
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
        ?ExpandQuery $query = null,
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
        PostFileLinksLinkBody|null $body = null,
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
