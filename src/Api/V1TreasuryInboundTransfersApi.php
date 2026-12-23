<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\InboundTransfer;
use \StripeSDK\DTOs\V1\Treasury\InboundTransfers\Post;
use \StripeSDK\DTOs\V1\Treasury\InboundTransfers\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryInboundTransfersQuery};

final class V1TreasuryInboundTransfersApi extends StripeSDK
{
    public static function get(
        GetTreasuryInboundTransfersQuery $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): InboundTransfer|Error|null {
        /** @var InboundTransfer|Error|null $result */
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
            responses: [200 => InboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): InboundTransfer|Error|null {
        /** @var InboundTransfer|Error|null $result */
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
            responses: [200 => InboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
