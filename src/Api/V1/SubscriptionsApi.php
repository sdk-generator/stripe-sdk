<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Subscription};
use \StripeSDK\DTOs\V1\Subscriptions\Post;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\{Delete, Post as BySubscriptionExposedIdPost};
use \StripeSDK\DTOs\V1\Subscriptions\Get\Response200;
use \StripeSDK\Path\V1\Subscriptions\BySubscriptionExposedId;
use \StripeSDK\Query\V1\Subscriptions\Get;
use \StripeSDK\Query\V1\Subscriptions\BySubscriptionExposedId\Get as BySubscriptionExposedIdGet;

final class SubscriptionsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscriptions',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscriptions',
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
            responses: [200 => Subscription::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteBySubscriptionExposedId(
        BySubscriptionExposedId $path,
        Delete|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/subscriptions/{subscription_exposed_id}',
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
            responses: [200 => Subscription::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySubscriptionExposedId(
        BySubscriptionExposedId $path,
        ?BySubscriptionExposedIdGet $query = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscriptions/{subscription_exposed_id}',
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
            responses: [200 => Subscription::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySubscriptionExposedId(
        BySubscriptionExposedId $path,
        BySubscriptionExposedIdPost|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscriptions/{subscription_exposed_id}',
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
            responses: [200 => Subscription::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
