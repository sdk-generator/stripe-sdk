<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeleteSubscriptionItemsItemBody, DeletedSubscriptionItem, Error, GetSubscriptionItemsResponse200,
    PostSubscriptionItemsBody, PostSubscriptionItemsItemBody, SubscriptionItem
};
use \StripeSDK\Path\ItemPath;
use \StripeSDK\Query\{ExpandQuery, GetSubscriptionItemsQuery};

final class V1SubscriptionItemsApi extends StripeSDK
{
    public static function get(
        GetSubscriptionItemsQuery $query,
        ?Connector $connector = null,
    ): GetSubscriptionItemsResponse200|Error|null {
        /** @var GetSubscriptionItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscription_items',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetSubscriptionItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostSubscriptionItemsBody $body,
        ?Connector $connector = null,
    ): SubscriptionItem|Error|null {
        /** @var SubscriptionItem|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscription_items',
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
            responses: [200 => SubscriptionItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByItem(
        ItemPath $path,
        DeleteSubscriptionItemsItemBody|null $body = null,
        ?Connector $connector = null,
    ): DeletedSubscriptionItem|Error|null {
        /** @var DeletedSubscriptionItem|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/subscription_items/{item}',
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
            responses: [200 => DeletedSubscriptionItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByItem(
        ItemPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): SubscriptionItem|Error|null {
        /** @var SubscriptionItem|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscription_items/{item}',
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
            responses: [200 => SubscriptionItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByItem(
        ItemPath $path,
        PostSubscriptionItemsItemBody|null $body = null,
        ?Connector $connector = null,
    ): SubscriptionItem|Error|null {
        /** @var SubscriptionItem|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscription_items/{item}',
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
            responses: [200 => SubscriptionItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
