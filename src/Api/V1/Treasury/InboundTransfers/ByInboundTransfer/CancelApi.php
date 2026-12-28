<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury\InboundTransfers\ByInboundTransfer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\InboundTransfer;
use \StripeSDK\DTOs\V1\Treasury\InboundTransfers\ByInboundTransfer\Cancel\Post;
use \StripeSDK\Path\V1\Treasury\InboundTransfers\ByInboundTransfer\Cancel;

final class CancelApi extends StripeSDK
{
    public static function postByInboundTransfer(
        Cancel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): InboundTransfer|Error|null {
        /** @var InboundTransfer|Error|null $result */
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
            responses: [200 => InboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
