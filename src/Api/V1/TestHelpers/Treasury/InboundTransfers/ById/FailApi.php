<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Treasury\InboundTransfers\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\InboundTransfer;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post;
use \StripeSDK\Path\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail;

final class FailApi extends StripeSDK
{
    public static function postById(
        Fail $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): InboundTransfer|Error|null {
        /** @var InboundTransfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/inbound_transfers/{id}/fail',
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
