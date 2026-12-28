<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\Meter;
use \StripeSDK\DTOs\V1\Billing\Meters\Post;
use \StripeSDK\DTOs\V1\Billing\Meters\ById\Post as ByIdPost;
use \StripeSDK\DTOs\V1\Billing\Meters\Get\Response200;
use \StripeSDK\Path\V1\Billing\Meters\ById;
use \StripeSDK\Query\V1\Billing\Meters\Get;
use \StripeSDK\Query\V1\Billing\Meters\ById\Get as ByIdGet;

final class MetersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/meters',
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
    ): Meter|Error|null {
        /** @var Meter|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meters',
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
            responses: [200 => Meter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): Meter|Error|null {
        /** @var Meter|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/meters/{id}',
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
            responses: [200 => Meter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        ById $path,
        ByIdPost|null $body = null,
        ?Connector $connector = null,
    ): Meter|Error|null {
        /** @var Meter|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meters/{id}',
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
            responses: [200 => Meter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
