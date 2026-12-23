<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTreasuryInboundTransfersInboundTransferCancelBody, TreasuryInboundTransfer};
use \StripeSDK\Path\InboundTransferPath;

final class V1TreasuryInboundTransfersCancelApi extends StripeSDK
{
    public static function postByInboundTransfer(
        InboundTransferPath $path,
        PostTreasuryInboundTransfersInboundTransferCancelBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryInboundTransfer|Error|null {
        /** @var TreasuryInboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/inbound_transfers/{inbound_transfer}/cancel',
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
            responses: [200 => TreasuryInboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
