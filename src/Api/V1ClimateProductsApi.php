<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{ClimateProduct, Error, GetClimateProductsResponse200};
use \StripeSDK\Path\ProductPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1ClimateProductsApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetClimateProductsResponse200|Error|null {
        /** @var GetClimateProductsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/climate/products',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetClimateProductsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByProduct(
        ProductPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ClimateProduct|Error|null {
        /** @var ClimateProduct|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/climate/products/{product}',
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
            responses: [200 => ClimateProduct::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
