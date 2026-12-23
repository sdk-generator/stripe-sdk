<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersTreasuryInboundTransfersIdSucceedBody, TreasuryInboundTransfer};
use \StripeSDK\Path\IdPathb7a765a9;

final class V1TestHelpersTreasuryInboundTransfersSucceedApi extends StripeSDK
{
    public static function postById(
        IdPathb7a765a9 $path,
        PostTestHelpersTreasuryInboundTransfersIdSucceedBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryInboundTransfer|Error|null {
        /** @var TreasuryInboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/inbound_transfers/{id}/succeed',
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
