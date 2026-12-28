<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Price};
use \StripeSDK\DTOs\V1\Prices\Post;
use \StripeSDK\DTOs\V1\Prices\ByPrice\Post as ByPricePost;
use \StripeSDK\DTOs\V1\Prices\Get\Response200;
use \StripeSDK\Path\V1\Prices\ByPrice;
use \StripeSDK\Query\V1\Prices\Get;
use \StripeSDK\Query\V1\Prices\ByPrice\Get as ByPriceGet;

final class PricesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/prices',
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
    ): Price|Error|null {
        /** @var Price|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/prices',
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
            responses: [200 => Price::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPrice(
        ByPrice $path,
        ?ByPriceGet $query = null,
        ?Connector $connector = null,
    ): Price|Error|null {
        /** @var Price|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/prices/{price}',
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
            responses: [200 => Price::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPrice(
        ByPrice $path,
        ByPricePost|null $body = null,
        ?Connector $connector = null,
    ): Price|Error|null {
        /** @var Price|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/prices/{price}',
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
            responses: [200 => Price::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
