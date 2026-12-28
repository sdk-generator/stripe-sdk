<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedDiscount, Discount as DTOsDiscount, Error};
use \StripeSDK\Path\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount;
use \StripeSDK\Query\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Discount\Get;

final class DiscountApi extends StripeSDK
{
    public static function deleteByCustomerAndSubscriptionExposedId(
        Discount $path,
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
        Discount $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): DTOsDiscount|Error|null {
        /** @var DTOsDiscount|Error|null $result */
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
            responses: [200 => DTOsDiscount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
