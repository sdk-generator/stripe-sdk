<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Charge, Error};
use \StripeSDK\DTOs\V1\Charges\Post;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Post as Post2;
use \StripeSDK\DTOs\V1\Charges\Get\Response200;
use \StripeSDK\Path\ChargePath7524d024;
use \StripeSDK\Query\{ExpandQuery, GetChargesQuery};

final class V1ChargesApi extends StripeSDK
{
    public static function get(
        ?GetChargesQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/charges',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): Charge|Error|null {
        /** @var Charge|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges',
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
            responses: [200 => Charge::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCharge(
        ChargePath7524d024 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Charge|Error|null {
        /** @var Charge|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/charges/{charge}',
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
            responses: [200 => Charge::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCharge(
        ChargePath7524d024 $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Charge|Error|null {
        /** @var Charge|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges/{charge}',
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
            responses: [200 => Charge::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
