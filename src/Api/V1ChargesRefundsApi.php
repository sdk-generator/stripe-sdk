<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetChargesChargeRefundsResponse200, PostChargesChargeRefundsBody, PostChargesChargeRefundsRefundBody, Refund
};
use \StripeSDK\Path\{ChargePath2d7acaf8, ChargeRefundPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuerybc123874, ExpandQuery};

final class V1ChargesRefundsApi extends StripeSDK
{
    public static function getByCharge(
        string $charge,
        ?EndingBeforeExpandLimitStartingAfterQuerybc123874 $query = null,
        ?Connector $connector = null,
    ): GetChargesChargeRefundsResponse200|Error|null {
        /** @var GetChargesChargeRefundsResponse200|Error|null $result */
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
            responses: [200 => GetChargesChargeRefundsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCharge(
        ChargePath2d7acaf8 $path,
        PostChargesChargeRefundsBody|null $body = null,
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
        PostChargesChargeRefundsRefundBody|null $body = null,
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
