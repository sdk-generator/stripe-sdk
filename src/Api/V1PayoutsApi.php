<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPayoutsResponse200, Payout, PostPayoutsBody, PostPayoutsPayoutBody};
use \StripeSDK\Path\PayoutPath;
use \StripeSDK\Query\{ExpandQuery, GetPayoutsQuery};

final class V1PayoutsApi extends StripeSDK
{
    public static function get(
        ?GetPayoutsQuery $query = null,
        ?Connector $connector = null,
    ): GetPayoutsResponse200|Error|null {
        /** @var GetPayoutsResponse200|Error|null $result */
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
            responses: [200 => GetPayoutsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPayoutsBody $body,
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
        PostPayoutsPayoutBody|null $body = null,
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
