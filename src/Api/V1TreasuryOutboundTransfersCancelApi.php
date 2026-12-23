<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTreasuryOutboundTransfersOutboundTransferCancelBody, TreasuryOutboundTransfer};
use \StripeSDK\Path\OutboundTransferPath;

final class V1TreasuryOutboundTransfersCancelApi extends StripeSDK
{
    public static function postByOutboundTransfer(
        OutboundTransferPath $path,
        PostTreasuryOutboundTransfersOutboundTransferCancelBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryOutboundTransfer|Error|null {
        /** @var TreasuryOutboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/outbound_transfers/{outbound_transfer}/cancel',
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
            responses: [200 => TreasuryOutboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
