<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Subscription};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\{
    Delete, Post as BySubscriptionExposedIdPost
};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer\Subscriptions;
use \StripeSDK\Path\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId;
use \StripeSDK\Query\V1\Customers\ByCustomer\Subscriptions\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Get as BySubscriptionExposedIdGet;

final class SubscriptionsApi extends StripeSDK
{
    public static function getByCustomer(
        Subscriptions $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/subscriptions',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        Subscriptions $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/subscriptions',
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

    public static function deleteByCustomerAndSubscriptionExposedId(
        BySubscriptionExposedId $path,
        Delete|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}',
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

    public static function getByCustomerAndSubscriptionExposedId(
        BySubscriptionExposedId $path,
        ?BySubscriptionExposedIdGet $query = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}',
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

    public static function postByCustomerAndSubscriptionExposedId(
        BySubscriptionExposedId $path,
        BySubscriptionExposedIdPost|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}',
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
