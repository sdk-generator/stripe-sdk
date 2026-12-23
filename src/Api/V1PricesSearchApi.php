<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPricesSearchResponse200};
use \StripeSDK\Query\GetPricesSearchQuery;

final class V1PricesSearchApi extends StripeSDK
{
    public static function get(
        GetPricesSearchQuery $query,
        ?Connector $connector = null,
    ): GetPricesSearchResponse200|Error|null {
        /** @var GetPricesSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/prices/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetPricesSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
