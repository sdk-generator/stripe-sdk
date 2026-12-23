<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPricesResponse200, PostPricesBody, PostPricesPriceBody, Price};
use \StripeSDK\Path\PricePath;
use \StripeSDK\Query\{ExpandQuery, GetPricesQuery};

final class V1PricesApi extends StripeSDK
{
    public static function get(
        ?GetPricesQuery $query = null,
        ?Connector $connector = null,
    ): GetPricesResponse200|Error|null {
        /** @var GetPricesResponse200|Error|null $result */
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
            responses: [200 => GetPricesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPricesBody $body,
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
        PostPricesPriceBody|null $body = null,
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
