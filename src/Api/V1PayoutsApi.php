<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Payout};
use \StripeSDK\DTOs\V1\Payouts\Post;
use \StripeSDK\DTOs\V1\Payouts\ByPayout\Post as Post2;
use \StripeSDK\DTOs\V1\Payouts\Get\Response200;
use \StripeSDK\Path\PayoutPath;
use \StripeSDK\Query\{ExpandQuery, GetPayoutsQuery};

final class V1PayoutsApi extends StripeSDK
{
    public static function get(
        ?GetPayoutsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payouts',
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
    ): Payout|Error|null {
        /** @var Payout|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payouts',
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
            responses: [200 => Payout::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPayout(
        PayoutPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Payout|Error|null {
        /** @var Payout|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payouts/{payout}',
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
            responses: [200 => Payout::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPayout(
        PayoutPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Payout|Error|null {
        /** @var Payout|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payouts/{payout}',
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
            responses: [200 => Payout::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
