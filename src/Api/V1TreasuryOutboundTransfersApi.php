<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetTreasuryOutboundTransfersResponse200, PostTreasuryOutboundTransfersBody, TreasuryOutboundTransfer
};
use \StripeSDK\Path\OutboundTransferPath;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryOutboundTransfersQuery};

final class V1TreasuryOutboundTransfersApi extends StripeSDK
{
    public static function get(
        GetTreasuryOutboundTransfersQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryOutboundTransfersResponse200|Error|null {
        /** @var GetTreasuryOutboundTransfersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/outbound_transfers',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryOutboundTransfersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTreasuryOutboundTransfersBody $body,
        ?Connector $connector = null,
    ): TreasuryOutboundTransfer|Error|null {
        /** @var TreasuryOutboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/outbound_transfers',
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

    public static function getByOutboundTransfer(
        OutboundTransferPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryOutboundTransfer|Error|null {
        /** @var TreasuryOutboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/outbound_transfers/{outbound_transfer}',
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
            responses: [200 => TreasuryOutboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
