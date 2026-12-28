<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Topup};
use \StripeSDK\DTOs\V1\Topups\Post;
use \StripeSDK\DTOs\V1\Topups\ByTopup\Post as ByTopupPost;
use \StripeSDK\DTOs\V1\Topups\Get\Response200;
use \StripeSDK\Path\V1\Topups\ByTopup;
use \StripeSDK\Query\V1\Topups\Get;
use \StripeSDK\Query\V1\Topups\ByTopup\Get as ByTopupGet;

final class TopupsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/topups',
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
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/topups',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTopup(
        ByTopup $path,
        ?ByTopupGet $query = null,
        ?Connector $connector = null,
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/topups/{topup}',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByTopup(
        ByTopup $path,
        ByTopupPost|null $body = null,
        ?Connector $connector = null,
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/topups/{topup}',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
