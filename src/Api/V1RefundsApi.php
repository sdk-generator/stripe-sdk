<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetRefundsResponse200, PostRefundsBody, PostRefundsRefundBody, Refund};
use \StripeSDK\Query\{ExpandQuery, GetRefundsQuery};

final class V1RefundsApi extends StripeSDK
{
    public static function get(
        ?GetRefundsQuery $query = null,
        ?Connector $connector = null,
    ): GetRefundsResponse200|Error|null {
        /** @var GetRefundsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/refunds',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetRefundsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostRefundsBody|null $body = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/refunds',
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
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByRefund(
        string $refund,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/refunds/{refund}',
            path: new UriParams(['refund' => $refund]),
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByRefund(
        string $refund,
        PostRefundsRefundBody|null $body = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/refunds/{refund}',
            path: new UriParams(['refund' => $refund]),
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
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
