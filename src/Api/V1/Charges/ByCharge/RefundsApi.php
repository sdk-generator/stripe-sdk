<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Charges\ByCharge;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Refund};
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\Post as RefundsPost;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\ByRefund\Post as ByRefundPost;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\Get\Response200;
use \StripeSDK\Path\V1\Charges\ByCharge\Refunds\{ByRefund, Post};
use \StripeSDK\Query\V1\Charges\ByCharge\Refunds\Get;
use \StripeSDK\Query\V1\Charges\ByCharge\Refunds\ByRefund\Get as ByRefundGet;

final class RefundsApi extends StripeSDK
{
    public static function getByCharge(
        string $charge,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/charges/{charge}/refunds',
            path: new UriParams(['charge' => $charge]),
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

    public static function postByCharge(
        Post $path,
        RefundsPost|null $body = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges/{charge}/refunds',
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
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByChargeAndRefund(
        ByRefund $path,
        ?ByRefundGet $query = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/charges/{charge}/refunds/{refund}',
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
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByChargeAndRefund(
        ByRefund $path,
        ByRefundPost|null $body = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges/{charge}/refunds/{refund}',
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
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
