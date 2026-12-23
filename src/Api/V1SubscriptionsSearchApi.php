<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetSubscriptionsSearchResponse200};
use \StripeSDK\Query\GetSubscriptionsSearchQuery;

final class V1SubscriptionsSearchApi extends StripeSDK
{
    public static function get(
        GetSubscriptionsSearchQuery $query,
        ?Connector $connector = null,
    ): GetSubscriptionsSearchResponse200|Error|null {
        /** @var GetSubscriptionsSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscriptions/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetSubscriptionsSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
