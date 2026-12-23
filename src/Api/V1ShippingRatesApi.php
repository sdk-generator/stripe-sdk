<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetShippingRatesResponse200, PostShippingRatesBody, PostShippingRatesShippingRateTokenBody, ShippingRate
};
use \StripeSDK\Path\ShippingRateTokenPath;
use \StripeSDK\Query\{ExpandQuery, GetShippingRatesQuery};

final class V1ShippingRatesApi extends StripeSDK
{
    public static function get(
        ?GetShippingRatesQuery $query = null,
        ?Connector $connector = null,
    ): GetShippingRatesResponse200|Error|null {
        /** @var GetShippingRatesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/shipping_rates',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetShippingRatesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostShippingRatesBody $body,
        ?Connector $connector = null,
    ): ShippingRate|Error|null {
        /** @var ShippingRate|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/shipping_rates',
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
            responses: [200 => ShippingRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByShippingRateToken(
        ShippingRateTokenPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ShippingRate|Error|null {
        /** @var ShippingRate|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/shipping_rates/{shipping_rate_token}',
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
            responses: [200 => ShippingRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByShippingRateToken(
        ShippingRateTokenPath $path,
        PostShippingRatesShippingRateTokenBody|null $body = null,
        ?Connector $connector = null,
    ): ShippingRate|Error|null {
        /** @var ShippingRate|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/shipping_rates/{shipping_rate_token}',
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
            responses: [200 => ShippingRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
