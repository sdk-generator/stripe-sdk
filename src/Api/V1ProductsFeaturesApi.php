<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedProductFeature, Error, GetProductsProductFeaturesResponse200, PostProductsProductFeaturesBody, ProductFeature
};
use \StripeSDK\Path\{IdProductPath1da3c3fb, IdProductPathb2c7e6a8, ProductPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1ProductsFeaturesApi extends StripeSDK
{
    public static function getByProduct(
        ProductPath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetProductsProductFeaturesResponse200|Error|null {
        /** @var GetProductsProductFeaturesResponse200|Error|null $result */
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
            responses: [200 => GetProductsProductFeaturesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByProduct(
        ProductPath $path,
        PostProductsProductFeaturesBody $body,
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
        IdProductPath1da3c3fb $path,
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
        IdProductPathb2c7e6a8 $path,
        ?ExpandQuery $query = null,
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
