<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Climate\Orders\ByOrder;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Climate\Order;
use \StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Cancel\Post;
use \StripeSDK\Path\V1\Climate\Orders\ByOrder\Cancel;

final class CancelApi extends StripeSDK
{
    public static function postByOrder(
        Cancel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Order|Error|null {
        /** @var Order|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/climate/orders/{order}/cancel',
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
