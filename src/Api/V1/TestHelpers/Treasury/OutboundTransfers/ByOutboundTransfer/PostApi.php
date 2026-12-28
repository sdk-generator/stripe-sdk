<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\OutboundTransfer;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post\Post as PostPost;
use \StripeSDK\Path\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post;

final class PostApi extends StripeSDK
{
    public static function postByOutboundTransfer(
        Post $path,
        PostPost|null $body = null,
        ?Connector $connector = null,
    ): OutboundTransfer|Error|null {
        /** @var OutboundTransfer|Error|null $result */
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
            responses: [200 => OutboundTransfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
