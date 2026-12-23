<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Price};
use \StripeSDK\DTOs\V1\Prices\Post;
use \StripeSDK\DTOs\V1\Prices\ByPrice\Post as Post2;
use \StripeSDK\DTOs\V1\Prices\Get\Response200;
use \StripeSDK\Path\PricePath;
use \StripeSDK\Query\{ExpandQuery, GetPricesQuery};

final class V1PricesApi extends StripeSDK
{
    public static function get(
        ?GetPricesQuery $query = null,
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
        PricePath $path,
        ?ExpandQuery $query = null,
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
        PricePath $path,
        Post2|null $body = null,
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
