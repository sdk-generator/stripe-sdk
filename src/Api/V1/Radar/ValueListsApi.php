<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Radar;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedRadar\ValueList as DeletedRadarValueList;
use \StripeSDK\DTOs\Radar\ValueList;
use \StripeSDK\DTOs\V1\Radar\ValueLists\Post;
use \StripeSDK\DTOs\V1\Radar\ValueLists\ByValueList\Post as ByValueListPost;
use \StripeSDK\DTOs\V1\Radar\ValueLists\Get\Response200;
use \StripeSDK\Path\V1\Radar\ValueLists\ByValueList;
use \StripeSDK\Query\V1\Radar\ValueLists\Get;
use \StripeSDK\Query\V1\Radar\ValueLists\ByValueList\Get as ByValueListGet;

final class ValueListsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ByValueList $path,
        ?Connector $connector = null,
    ): DeletedRadarValueList|Error|null {
        /** @var DeletedRadarValueList|Error|null $result */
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
            responses: [200 => DeletedRadarValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByValueList(
        ByValueList $path,
        ?ByValueListGet $query = null,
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
        ByValueList $path,
        ByValueListPost|null $body = null,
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
