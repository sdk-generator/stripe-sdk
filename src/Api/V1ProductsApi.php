<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedProduct, Error, Product};
use \StripeSDK\DTOs\V1\Products\Post;
use \StripeSDK\DTOs\V1\Products\ById\Post as Post2;
use \StripeSDK\DTOs\V1\Products\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetProductsQuery};

final class V1ProductsApi extends StripeSDK
{
    public static function get(
        ?GetProductsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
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
        Post2|null $body = null,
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
