<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersTreasuryOutboundPaymentsIdReturnBody, TreasuryOutboundPayment};
use \StripeSDK\Path\IdPathb7a765a9;

final class V1TestHelpersTreasuryOutboundPaymentsReturnApi extends StripeSDK
{
    public static function postById(
        IdPathb7a765a9 $path,
        PostTestHelpersTreasuryOutboundPaymentsIdReturnBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryOutboundPayment|Error|null {
        /** @var TreasuryOutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/outbound_payments/{id}/return',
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
            responses: [200 => TreasuryOutboundPayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
