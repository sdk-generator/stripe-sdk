<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedRadar\ValueList as ValueList2;
use \StripeSDK\DTOs\Radar\ValueList;
use \StripeSDK\DTOs\V1\Radar\ValueLists\Post;
use \StripeSDK\DTOs\V1\Radar\ValueLists\ByValueList\Post as Post2;
use \StripeSDK\DTOs\V1\Radar\ValueLists\Get\Response200;
use \StripeSDK\Path\ValueListPath;
use \StripeSDK\Query\{ExpandQuery, GetRadarValueListsQuery};

final class V1RadarValueListsApi extends StripeSDK
{
    public static function get(
        ?GetRadarValueListsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/radar/value_lists',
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
    ): ValueList|Error|null {
        /** @var ValueList|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/radar/value_lists',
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
            responses: [200 => ValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByValueList(
        ValueListPath $path,
        ?Connector $connector = null,
    ): ValueList2|Error|null {
        /** @var ValueList2|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/radar/value_lists/{value_list}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ValueList2::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByValueList(
        ValueListPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ValueList|Error|null {
        /** @var ValueList|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/radar/value_lists/{value_list}',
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
            responses: [200 => ValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByValueList(
        ValueListPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): ValueList|Error|null {
        /** @var ValueList|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/radar/value_lists/{value_list}',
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
            responses: [200 => ValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
