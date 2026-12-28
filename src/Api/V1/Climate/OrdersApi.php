<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Climate;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Climate\Order;
use \StripeSDK\DTOs\V1\Climate\Orders\Post;
use \StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post as ByOrderPost;
use \StripeSDK\DTOs\V1\Climate\Orders\Get\Response200;
use \StripeSDK\Path\V1\Climate\Orders\ByOrder;
use \StripeSDK\Query\V1\Climate\Orders\Get;
use \StripeSDK\Query\V1\Climate\Orders\ByOrder\Get as ByOrderGet;

final class OrdersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/climate/orders',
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
    ): Order|Error|null {
        /** @var Order|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/climate/orders',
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
            responses: [200 => Order::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByOrder(
        ByOrder $path,
        ?ByOrderGet $query = null,
        ?Connector $connector = null,
    ): Order|Error|null {
        /** @var Order|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/climate/orders/{order}',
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
            responses: [200 => Order::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByOrder(
        ByOrder $path,
        ByOrderPost|null $body = null,
        ?Connector $connector = null,
    ): Order|Error|null {
        /** @var Order|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/climate/orders/{order}',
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
            responses: [200 => Order::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
