<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedDiscount, Error};
use \StripeSDK\Path\SubscriptionExposedIdPath;

final class V1SubscriptionsDiscountApi extends StripeSDK
{
    public static function deleteBySubscriptionExposedId(
        SubscriptionExposedIdPath $path,
        ?Connector $connector = null,
    ): DeletedDiscount|Error|null {
        /** @var DeletedDiscount|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/subscriptions/{subscription_exposed_id}/discount',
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
}
