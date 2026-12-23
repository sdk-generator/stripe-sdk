<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersRefundsRefundExpireBody, Refund};

final class V1TestHelpersRefundsExpireApi extends StripeSDK
{
    public static function postByRefund(
        string $refund,
        PostTestHelpersRefundsRefundExpireBody|null $body = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/refunds/{refund}/expire',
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
