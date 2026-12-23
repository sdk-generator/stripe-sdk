<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersTreasuryOutboundTransfersOutboundTransferPostBody, TreasuryOutboundTransfer};
use \StripeSDK\Path\OutboundTransferPath;

final class V1TestHelpersTreasuryOutboundTransfersPostApi extends StripeSDK
{
    public static function postByOutboundTransfer(
        OutboundTransferPath $path,
        PostTestHelpersTreasuryOutboundTransfersOutboundTransferPostBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryOutboundTransfer|Error|null {
        /** @var TreasuryOutboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/outbound_transfers/{outbound_transfer}/post',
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
