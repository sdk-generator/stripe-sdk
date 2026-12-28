<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedProduct, Error, Product};
use \StripeSDK\DTOs\V1\Products\Post;
use \StripeSDK\DTOs\V1\Products\ById\Post as ByIdPost;
use \StripeSDK\DTOs\V1\Products\Get\Response200;
use \StripeSDK\Path\V1\Products\ById;
use \StripeSDK\Query\V1\Products\Get;
use \StripeSDK\Query\V1\Products\ById\Get as ByIdGet;

final class ProductsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ById $path,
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
        ById $path,
        ?ByIdGet $query = null,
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
        ById $path,
        ByIdPost|null $body = null,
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
