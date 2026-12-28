<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Climate;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Climate\Product;
use \StripeSDK\DTOs\V1\Climate\Products\Get\Response200;
use \StripeSDK\Path\V1\Climate\Products\ByProduct;
use \StripeSDK\Query\V1\Climate\Products\Get;
use \StripeSDK\Query\V1\Climate\Products\ByProduct\Get as ByProductGet;

final class ProductsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByProduct(
        ByProduct $path,
        ?ByProductGet $query = null,
        ?Connector $connector = null,
    ): Product|Error|null {
        /** @var Product|Error|null $result */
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
            responses: [200 => Product::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
