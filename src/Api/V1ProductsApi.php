<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{DeletedProduct, Error, GetProductsResponse200, PostProductsBody, PostProductsIdBody, Product};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetProductsQuery};

final class V1ProductsApi extends StripeSDK
{
    public static function get(
        ?GetProductsQuery $query = null,
        ?Connector $connector = null,
    ): GetProductsResponse200|Error|null {
        /** @var GetProductsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/products',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetProductsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostProductsBody $body,
        ?Connector $connector = null,
    ): Product|Error|null {
        /** @var Product|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/products',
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
            responses: [200 => Product::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteById(
        IdPathb7a765a9 $path,
        ?Connector $connector = null,
    ): DeletedProduct|Error|null {
        /** @var DeletedProduct|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/products/{id}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedProduct::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Product|Error|null {
        /** @var Product|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/products/{id}',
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

    public static function postById(
        IdPathb7a765a9 $path,
        PostProductsIdBody|null $body = null,
        ?Connector $connector = null,
    ): Product|Error|null {
        /** @var Product|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/products/{id}',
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
            responses: [200 => Product::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
