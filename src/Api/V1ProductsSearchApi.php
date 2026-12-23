<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetProductsSearchResponse200};
use \StripeSDK\Query\GetProductsSearchQuery;

final class V1ProductsSearchApi extends StripeSDK
{
    public static function get(
        GetProductsSearchQuery $query,
        ?Connector $connector = null,
    ): GetProductsSearchResponse200|Error|null {
        /** @var GetProductsSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/products/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetProductsSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
