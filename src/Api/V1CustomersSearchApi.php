<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetCustomersSearchResponse200};
use \StripeSDK\Query\GetCustomersSearchQuery;

final class V1CustomersSearchApi extends StripeSDK
{
    public static function get(
        GetCustomersSearchQuery $query,
        ?Connector $connector = null,
    ): GetCustomersSearchResponse200|Error|null {
        /** @var GetCustomersSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetCustomersSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
