<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Refund};
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\Post;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\ByRefund\Post as Post2;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refunds\Get\Response200;
use \StripeSDK\Path\{ChargePath2d7acaf8, ChargeRefundPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuerybc123874, ExpandQuery};

final class V1ChargesRefundsApi extends StripeSDK
{
    public static function getByCharge(
        string $charge,
        ?EndingBeforeExpandLimitStartingAfterQuerybc123874 $query = null,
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
        ChargePath2d7acaf8 $path,
        Post|null $body = null,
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
        ChargeRefundPath $path,
        ?ExpandQuery $query = null,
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
        ChargeRefundPath $path,
        Post2|null $body = null,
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
