<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\OutboundTransfer;
use \StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post;
use \StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Get\Response200;
use \StripeSDK\Path\V1\Treasury\OutboundTransfers\ByOutboundTransfer;
use \StripeSDK\Query\V1\Treasury\OutboundTransfers\Get;
use \StripeSDK\Query\V1\Treasury\OutboundTransfers\ByOutboundTransfer\Get as ByOutboundTransferGet;

final class OutboundTransfersApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): OutboundTransfer|Error|null {
        /** @var OutboundTransfer|Error|null $result */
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
            responses: [200 => OutboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByOutboundTransfer(
        ByOutboundTransfer $path,
        ?ByOutboundTransferGet $query = null,
        ?Connector $connector = null,
    ): OutboundTransfer|Error|null {
        /** @var OutboundTransfer|Error|null $result */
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
            responses: [200 => OutboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
