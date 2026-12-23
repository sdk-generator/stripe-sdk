<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedSubscriptionItem, Error, SubscriptionItem};
use \StripeSDK\DTOs\V1\SubscriptionItems\Post;
use \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\{Delete, Post as Post2};
use \StripeSDK\DTOs\V1\SubscriptionItems\Get\Response200;
use \StripeSDK\Path\ItemPath;
use \StripeSDK\Query\{ExpandQuery, GetSubscriptionItemsQuery};

final class V1SubscriptionItemsApi extends StripeSDK
{
    public static function get(
        GetSubscriptionItemsQuery $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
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
        Delete|null $body = null,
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
        Post2|null $body = null,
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
