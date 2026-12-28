<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Radar;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedRadar\ValueListItem as DeletedRadarValueListItem;
use \StripeSDK\DTOs\Radar\ValueListItem;
use \StripeSDK\DTOs\V1\Radar\ValueListItems\Post;
use \StripeSDK\DTOs\V1\Radar\ValueListItems\Get\Response200;
use \StripeSDK\Path\V1\Radar\ValueListItems\ByItem;
use \StripeSDK\Query\V1\Radar\ValueListItems\Get;
use \StripeSDK\Query\V1\Radar\ValueListItems\ByItem\Get as ByItemGet;

final class ValueListItemsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): ValueListItem|Error|null {
        /** @var ValueListItem|Error|null $result */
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
            responses: [200 => ValueListItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByItem(
        ByItem $path,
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
        ByItem $path,
        ?ByItemGet $query = null,
        ?Connector $connector = null,
    ): ValueListItem|Error|null {
        /** @var ValueListItem|Error|null $result */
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
            responses: [200 => ValueListItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
