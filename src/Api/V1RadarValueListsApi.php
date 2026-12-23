<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedRadarValueList, Error, GetRadarValueListsResponse200, PostRadarValueListsBody,
    PostRadarValueListsValueListBody, RadarValueList
};
use \StripeSDK\Path\ValueListPath;
use \StripeSDK\Query\{ExpandQuery, GetRadarValueListsQuery};

final class V1RadarValueListsApi extends StripeSDK
{
    public static function get(
        ?GetRadarValueListsQuery $query = null,
        ?Connector $connector = null,
    ): GetRadarValueListsResponse200|Error|null {
        /** @var GetRadarValueListsResponse200|Error|null $result */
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
            responses: [200 => GetRadarValueListsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostRadarValueListsBody $body,
        ?Connector $connector = null,
    ): RadarValueList|Error|null {
        /** @var RadarValueList|Error|null $result */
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
            responses: [200 => RadarValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByValueList(
        ValueListPath $path,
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
        ValueListPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): RadarValueList|Error|null {
        /** @var RadarValueList|Error|null $result */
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
            responses: [200 => RadarValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByValueList(
        ValueListPath $path,
        PostRadarValueListsValueListBody|null $body = null,
        ?Connector $connector = null,
    ): RadarValueList|Error|null {
        /** @var RadarValueList|Error|null $result */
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
            responses: [200 => RadarValueList::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
