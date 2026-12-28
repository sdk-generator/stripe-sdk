<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Products\ByProduct;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedProductFeature, Error, ProductFeature};
use \StripeSDK\DTOs\V1\Products\ByProduct\Features\Post;
use \StripeSDK\DTOs\V1\Products\ByProduct\Features\Get\Response200;
use \StripeSDK\Path\V1\Products\ByProduct\Features;
use \StripeSDK\Path\V1\Products\ByProduct\Features\ById;
use \StripeSDK\Query\V1\Products\ByProduct\Features\Get;
use \StripeSDK\Query\V1\Products\ByProduct\Features\ById\Get as ByIdGet;

final class FeaturesApi extends StripeSDK
{
    public static function getByProduct(
        Features $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/products/{product}/features',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByProduct(
        Features $path,
        Post $body,
        ?Connector $connector = null,
    ): ProductFeature|Error|null {
        /** @var ProductFeature|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/products/{product}/features',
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
            responses: [200 => ProductFeature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByProductAndId(
        ById $path,
        ?Connector $connector = null,
    ): DeletedProductFeature|Error|null {
        /** @var DeletedProductFeature|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/products/{product}/features/{id}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedProductFeature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByProductAndId(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): ProductFeature|Error|null {
        /** @var ProductFeature|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/products/{product}/features/{id}',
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
            responses: [200 => ProductFeature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
