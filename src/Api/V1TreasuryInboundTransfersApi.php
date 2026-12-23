<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetTreasuryInboundTransfersResponse200, PostTreasuryInboundTransfersBody, TreasuryInboundTransfer
};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryInboundTransfersQuery};

final class V1TreasuryInboundTransfersApi extends StripeSDK
{
    public static function get(
        GetTreasuryInboundTransfersQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryInboundTransfersResponse200|Error|null {
        /** @var GetTreasuryInboundTransfersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/inbound_transfers',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryInboundTransfersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTreasuryInboundTransfersBody $body,
        ?Connector $connector = null,
    ): TreasuryInboundTransfer|Error|null {
        /** @var TreasuryInboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/inbound_transfers',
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

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryInboundTransfer|Error|null {
        /** @var TreasuryInboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/inbound_transfers/{id}',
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
            responses: [200 => TreasuryInboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
