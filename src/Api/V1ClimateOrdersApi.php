<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    ClimateOrder, Error, GetClimateOrdersResponse200, PostClimateOrdersBody, PostClimateOrdersOrderBody
};
use \StripeSDK\Path\OrderPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1ClimateOrdersApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetClimateOrdersResponse200|Error|null {
        /** @var GetClimateOrdersResponse200|Error|null $result */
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
            responses: [200 => GetClimateOrdersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostClimateOrdersBody $body,
        ?Connector $connector = null,
    ): ClimateOrder|Error|null {
        /** @var ClimateOrder|Error|null $result */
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
            responses: [200 => ClimateOrder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByOrder(
        OrderPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ClimateOrder|Error|null {
        /** @var ClimateOrder|Error|null $result */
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
            responses: [200 => ClimateOrder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByOrder(
        OrderPath $path,
        PostClimateOrdersOrderBody|null $body = null,
        ?Connector $connector = null,
    ): ClimateOrder|Error|null {
        /** @var ClimateOrder|Error|null $result */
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
            responses: [200 => ClimateOrder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
