<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedRadarValueListItem, Error, GetRadarValueListItemsResponse200, PostRadarValueListItemsBody, RadarValueListItem
};
use \StripeSDK\Path\ItemPath;
use \StripeSDK\Query\{ExpandQuery, GetRadarValueListItemsQuery};

final class V1RadarValueListItemsApi extends StripeSDK
{
    public static function get(
        GetRadarValueListItemsQuery $query,
        ?Connector $connector = null,
    ): GetRadarValueListItemsResponse200|Error|null {
        /** @var GetRadarValueListItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/radar/value_list_items',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetRadarValueListItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostRadarValueListItemsBody $body,
        ?Connector $connector = null,
    ): RadarValueListItem|Error|null {
        /** @var RadarValueListItem|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/radar/value_list_items',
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
            responses: [200 => RadarValueListItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByItem(
        ItemPath $path,
        ?Connector $connector = null,
    ): DeletedRadarValueListItem|Error|null {
        /** @var DeletedRadarValueListItem|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/radar/value_list_items/{item}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedRadarValueListItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByItem(
        ItemPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): RadarValueListItem|Error|null {
        /** @var RadarValueListItem|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/radar/value_list_items/{item}',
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
            responses: [200 => RadarValueListItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
