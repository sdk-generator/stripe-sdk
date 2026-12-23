<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{ClimateOrder, Error, PostClimateOrdersOrderCancelBody};
use \StripeSDK\Path\OrderPath;

final class V1ClimateOrdersCancelApi extends StripeSDK
{
    public static function postByOrder(
        OrderPath $path,
        PostClimateOrdersOrderCancelBody|null $body = null,
        ?Connector $connector = null,
    ): ClimateOrder|Error|null {
        /** @var ClimateOrder|Error|null $result */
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
            responses: [200 => ClimateOrder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
