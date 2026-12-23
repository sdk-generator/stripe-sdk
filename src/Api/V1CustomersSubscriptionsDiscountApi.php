<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedDiscount, Discount, Error};
use \StripeSDK\Path\CustomerSubscriptionExposedIdPath;
use \StripeSDK\Query\ExpandQuery;

final class V1CustomersSubscriptionsDiscountApi extends StripeSDK
{
    public static function deleteByCustomerAndSubscriptionExposedId(
        CustomerSubscriptionExposedIdPath $path,
        ?Connector $connector = null,
    ): DeletedDiscount|Error|null {
        /** @var DeletedDiscount|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}/discount',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedDiscount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndSubscriptionExposedId(
        CustomerSubscriptionExposedIdPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Discount|Error|null {
        /** @var Discount|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/subscriptions/{subscription_exposed_id}/discount',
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
            responses: [200 => Discount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
